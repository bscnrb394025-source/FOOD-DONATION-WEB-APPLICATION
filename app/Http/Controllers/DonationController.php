<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\MatchingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with('donor.user')
            ->latest('date_posted')
            ->paginate(12);

        return view('donations.index', compact('donations'));
    }

    public function create()
    {
        return view('donations.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'food_type' => ['required', 'string', 'max:120'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:1000'],
            'expiry_date' => ['required', 'date', 'after_or_equal:today'],
            'location' => ['required', 'string', 'max:150'],
        ]);

        $data['donor_id'] = Auth::user()->donor->donor_id;
        $data['status'] = 'pledged';
        $data['date_posted'] = now();

        $donation = Donation::create($data);

        return redirect()
            ->route('dashboard')
            ->with('success', "Donation #{$donation->donation_id} posted.");
    }

    public function show(Donation $donation)
    {
        $donation->load(
            'donor.user',
            'match.request.recipient.user'
        );

        return view('donations.show', compact('donation'));
    }

    public function edit(Donation $donation)
    {
        $this->authorizeDonor($donation);

        return view('donations.edit', compact('donation'));
    }

    public function update(Request $request, Donation $donation)
    {
        $this->authorizeDonor($donation);

        $data = $request->validate([
            'food_type' => ['required', 'string', 'max:120'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:1000'],
            'expiry_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:150'],
        ]);

        $donation->update($data);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Donation updated.');
    }

    public function destroy(Donation $donation)
    {
        $this->authorizeDonor($donation);

        $donation->update(['status' => 'withdrawn']);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Donation withdrawn.');
    }

    private function authorizeDonor(Donation $donation): void
    {
        abort_unless(
            Auth::user()->donor?->donor_id === $donation->donor_id,
            403
        );
    }
}