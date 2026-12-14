<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\DonationMatch;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        }

        if ($user->role === 'donor') {
            $donations = Donation::with('match.request.recipient.user')
                ->where('donor_id', $user->donor->donor_id)
                ->latest('date_posted')
                ->get();

            return view('dashboard.donor', compact('donations'));
        }

        $donations = Donation::with('donor.user')
            ->available()
            ->latest('date_posted')
            ->get();

        $requests = DonationRequest::with(['donation', 'match'])
            ->where('recipient_id', $user->recipient->recipient_id)
            ->latest()
            ->get();

        return view('dashboard.recipient', compact('donations', 'requests'));
    }
}
