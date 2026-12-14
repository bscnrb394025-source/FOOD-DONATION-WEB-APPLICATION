<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\DonationMatch;
use App\Models\Notification;
use App\Models\Receipt;
use App\Services\MatchingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequestController extends Controller
{
    public function store(
        Request $request,
        Donation $donation,
        MatchingService $matching
    ) {
        abort_if(
            $donation->status !== 'pledged',
            422,
            'This donation is no longer available.'
        );

        $data = $request->validate([
            'quantity_needed' => ['required', 'integer', 'min:1'],
            'urgency_level' => ['required', 'in:low,medium,high'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($data['quantity_needed'] > $donation->quantity) {
            return back()->withErrors([
                'quantity_needed' =>
                    'Requested quantity exceeds the available quantity.'
            ]);
        }

        $recipient = $request->user()->recipient;

        $existing = DonationRequest::where(
            'donation_id',
            $donation->donation_id
        )
            ->where('recipient_id', $recipient->recipient_id)
            ->whereIn('status', ['pending', 'matched'])
            ->exists();

        if ($existing) {
            return back()->withErrors([
                'quantity_needed' =>
                    'You already requested this donation.'
            ]);
        }

        DonationRequest::create([
            'recipient_id' => $recipient->recipient_id,
            'donation_id' => $donation->donation_id,
            'quantity_needed' => $data['quantity_needed'],
            'urgency_level' => $data['urgency_level'],
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        $match = $matching->match($donation);

        return back()->with(
            'success',
            $match
                ? 'Request submitted and matched successfully.'
                : 'Request submitted. The donation remains available while other requests are considered.'
        );
    }

    public function cancel(
        Request $request,
        DonationRequest $requestModel
    ) {
        abort_unless(
            $requestModel->recipient->user_id ==
            $request->user()->user_id,
            403
        );

        $requestModel->update([
            'status' => 'cancelled'
        ]);

        return back()->with('success', 'Request cancelled.');
    }

    public function updateStatus(
        Request $request,
        DonationMatch $match
    ) {
        $user = $request->user();

        $allowed = [
            'matched',
            'in_transit',
            'delivered'
        ];

        $status = $request->validate([
            'delivery_status' => [
                'required',
                'in:' . implode(',', $allowed)
            ]
        ])['delivery_status'];

        $isDonor =
            $match->donation->donor->user_id == $user->user_id;

        $isRecipient =
            $match->request->recipient->user_id == $user->user_id;

        abort_unless(
            $isDonor || $isRecipient || $user->role === 'admin',
            403
        );

        abort_if(
            $match->delivery_status === 'confirmed',
            422,
            'This donation has already been completed.'
        );

        $match->update([
            'delivery_status' => $status
        ]);

        if ($status === 'in_transit') {
            $match->donation->update([
                'status' => 'in_transit'
            ]);
        } elseif ($status === 'delivered') {
            $match->donation->update([
                'status' => 'delivered'
            ]);
        }

        $recipientUserId =
            $match->request->recipient->user_id;

        $donorUserId =
            $match->donation->donor->user_id;

        foreach (
            array_unique([
                $recipientUserId,
                $donorUserId
            ]) as $uid
        ) {
            if ($uid != $user->user_id) {
                Notification::create([
                    'user_id' => $uid,
                    'message' =>
                        "Donation #{$match->donation_id} status changed to {$status}.",
                    'date_sent' => now(),
                    'read_status' => false,
                ]);
            }
        }

        return back()->with(
            'success',
            'Delivery status updated.'
        );
    }

    public function confirm(
        Request $request,
        DonationMatch $match
    ) {
        $user = $request->user();

        $result = DB::transaction(function () use ($match, $user) {

            $lockedMatch = DonationMatch::where(
                'match_id',
                $match->match_id
            )->lockForUpdate()->firstOrFail();

            $lockedMatch->load([
                'donation.donor',
                'request.recipient'
            ]);

            $donorUserId =
                $lockedMatch->donation->donor->user_id;

            $recipientUserId =
                $lockedMatch->request->recipient->user_id;

            $isDonor = $user->user_id == $donorUserId;
            $isRecipient = $user->user_id == $recipientUserId;

            abort_unless(
                $isDonor || $isRecipient,
                403,
                'Only the donor and recipient can confirm collection.'
            );

            abort_unless(
                in_array(
                    $lockedMatch->delivery_status,
                    ['delivered', 'confirmed']
                ),
                422,
                'The donation must be marked as delivered before confirmation.'
            );

            if ($isDonor && !$lockedMatch->donor_confirmed_at) {
                $lockedMatch->donor_confirmed_at = now();
            }

            if ($isRecipient && !$lockedMatch->recipient_confirmed_at) {
                $lockedMatch->recipient_confirmed_at = now();
            }

            $bothConfirmed =
                $lockedMatch->donor_confirmed_at !== null &&
                $lockedMatch->recipient_confirmed_at !== null;

            $lockedMatch->save();

            $otherUserId = $isDonor
                ? $recipientUserId
                : $donorUserId;

            if ($bothConfirmed) {

                $lockedMatch->update([
                    'delivery_status' => 'confirmed',
                    'confirmation_date' => now(),
                ]);

                $lockedMatch->donation->update([
                    'status' => 'completed'
                ]);

                $lockedMatch->request->update([
                    'status' => 'completed'
                ]);

                $receiptNumber = 'FS-' .
                    now()->format('Ymd') . '-' .
                    str_pad(
                        $lockedMatch->match_id,
                        6,
                        '0',
                        STR_PAD_LEFT
                    );

                Receipt::firstOrCreate(
                    [
                        'match_id' => $lockedMatch->match_id
                    ],
                    [
                        'receipt_number' => $receiptNumber,
                        'issued_at' => now(),
                    ]
                );

                Notification::create([
                    'user_id' => $otherUserId,
                    'message' =>
                        "Both parties confirmed donation #{$lockedMatch->donation_id}. Your receipt is ready.",
                    'date_sent' => now(),
                    'read_status' => false,
                ]);

                return 'completed';
            }

            Notification::create([
                'user_id' => $otherUserId,
                'message' =>
                    'The other party has confirmed collection. Please confirm your side to complete the donation.',
                'date_sent' => now(),
                'read_status' => false,
            ]);

            return 'waiting';
        });

        if ($result === 'completed') {
            return back()->with(
                'success',
                'Both parties have confirmed! The donation is completed and your receipt has been generated.'
            );
        }

        return back()->with(
            'success',
            'Your confirmation has been saved. Waiting for the other party to confirm.'
        );
    }
}
