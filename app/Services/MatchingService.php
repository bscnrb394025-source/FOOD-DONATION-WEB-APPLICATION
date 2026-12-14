<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\DonationMatch;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class MatchingService
{
    public function match(Donation $donation): ?DonationMatch
    {
        $requests = DonationRequest::with(['recipient.user'])
            ->where('donation_id', $donation->donation_id)
            ->where('status', 'pending')
            ->get();

        if ($requests->isEmpty()) {
            return null;
        }

        $best = $requests->sortByDesc(function ($request) use ($donation) {
            $score = 0;
            $recipientUser = $request->recipient->user;

            if (strcasecmp(trim($recipientUser->location ?? ''), trim($donation->location ?? '')) === 0) {
                $score += 40;
            }
            if (strcasecmp(trim($request->recipient->need_category ?? ''), trim($donation->food_type ?? '')) === 0) {
                $score += 30;
            }
            if ((int)$request->quantity_needed <= (int)$donation->quantity) {
                $score += 20;
            }
            if ($request->urgency_level === 'high') {
                $score += 10;
            }
            return $score;
        })->first();

        if (!$best) return null;

        return DB::transaction(function () use ($donation, $best) {
            $match = DonationMatch::create([
                'donation_id' => $donation->donation_id,
                'request_id' => $best->request_id,
                'match_date' => now(),
                'delivery_status' => 'matched',
            ]);

            $donation->update(['status' => 'matched']);
            $best->update(['status' => 'matched']);

            Notification::create([
                'user_id' => $donation->donor->user_id,
                'message' => "Your donation #{$donation->donation_id} has been matched.",
                'date_sent' => now(),
                'read_status' => false,
            ]);

            Notification::create([
                'user_id' => $best->recipient->user_id,
                'message' => "Your request has been matched to donation #{$donation->donation_id}.",
                'date_sent' => now(),
                'read_status' => false,
            ]);

            return $match;
        });
    }
}
