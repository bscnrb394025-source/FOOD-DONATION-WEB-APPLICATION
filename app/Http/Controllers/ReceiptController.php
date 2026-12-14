<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function show(Request $request, Receipt $receipt)
    {
        $receipt->load([
            'match.donation.donor.user',
            'match.request.recipient.user'
        ]);

        $user = $request->user();

        $donorUserId =
            $receipt->match->donation->donor->user_id;

        $recipientUserId =
            $receipt->match->request->recipient->user_id;

        abort_unless(
            $user->user_id == $donorUserId ||
            $user->user_id == $recipientUserId ||
            $user->role === 'admin',
            403
        );

        return view('receipts.show', compact('receipt'));
    }
}