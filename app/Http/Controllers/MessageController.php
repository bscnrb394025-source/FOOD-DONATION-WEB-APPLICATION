<?php

namespace App\Http\Controllers;

use App\Models\DonationMatch;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    private function authorizeMatch(DonationMatch $match, $user): void
    {
        $match->loadMissing([
            'donation.donor',
            'request.recipient'
        ]);

        $donor = $match->donation?->donor;
        $recipient = $match->request?->recipient;

        $isDonor = $donor &&
            $donor->user_id == $user->user_id;

        $isRecipient = $recipient &&
            $recipient->user_id == $user->user_id;

        abort_unless(
            $isDonor || $isRecipient || $user->role === 'admin',
            403,
            'You are not allowed to access this conversation.'
        );
    }

    public function index(Request $request, DonationMatch $match)
    {
        $this->authorizeMatch($match, $request->user());

        $match->loadMissing([
            'donation.donor',
            'request.recipient'
        ]);

        $donor = $match->donation->donor;
        $recipient = $match->request->recipient;

        $donorUser = User::find($donor->user_id);
        $recipientUser = User::find($recipient->user_id);

        abort_unless(
            $donorUser && $recipientUser,
            404,
            'The donor or recipient user account could not be found.'
        );

        $currentUser = $request->user();

        if ($currentUser->user_id == $donorUser->user_id) {
            $otherUser = $recipientUser;
        } else {
            $otherUser = $donorUser;
        }

        $messages = $match->messages()
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        return view('messages.index', compact(
            'match',
            'messages',
            'donorUser',
            'recipientUser',
            'otherUser'
        ));
    }

    public function store(Request $request, DonationMatch $match)
    {
        $this->authorizeMatch($match, $request->user());

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'match_id' => $match->match_id,
            'sender_user_id' => $request->user()->user_id,
            'message' => $data['message'],
        ]);

        return back()->with(
            'success',
            'Message sent successfully.'
        );
    }
}
