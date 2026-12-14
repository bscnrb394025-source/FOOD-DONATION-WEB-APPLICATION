<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    // Admin dashboard
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'donations' => Donation::count(),
            'pending' => Donation::where('status', 'pledged')->count(),
            'completed' => Donation::where('status', 'completed')->count(),
        ];

        $recentDonations = Donation::with('donor.user')
            ->latest('date_posted')
            ->take(10)
            ->get();

        return view('admin.index', compact('stats', 'recentDonations'));
    }

    // View all users
    public function users()
    {
        $users = User::latest()->paginate(20);

        return view('admin.users', compact('users'));
    }

    // Verify a user
    public function verify(User $user)
    {
        $user->update(['is_verified' => true]);

        return back()->with('success', 'User verified.');
    }

    // View reports
    public function reports()
    {
        $byStatus = Donation::select(
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status')
            ->pluck('total', 'status');

        $byFood = Donation::select(
                'food_type',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('food_type')
            ->orderByDesc('total')
            ->get();

        $stats = [
            'users' => User::count(),
            'donations' => Donation::count(),
            'pending' => Donation::where('status', 'pledged')->count(),
            'completed' => Donation::where('status', 'completed')->count(),
        ];

        return view('admin.reports', compact(
            'byStatus',
            'byFood',
            'stats'
        ));
    }

    // Download donations as CSV (opens in Excel)
    public function exportCsv()
    {
        $fileName = 'foodshare_report_' . date('Y-m-d_H-i-s') . '.csv';

        $columns = Schema::getColumnListing('donations');

        return response()->streamDownload(function () use ($columns) {
            $file = fopen('php://output', 'w');

            // Add UTF-8 marker for Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, $columns);

            DB::table('donations')->orderBy('donation_id')
                ->chunk(500, function ($donations) use ($file, $columns) {
                    foreach ($donations as $donation) {
                        $row = [];

                        foreach ($columns as $column) {
                            $row[] = $donation->$column ?? '';
                        }

                        fputcsv($file, $row);
                    }
                });

            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // Printable PDF report page
    public function exportPdf()
    {
        $stats = [
            'users' => User::count(),
            'donations' => Donation::count(),
            'pending' => Donation::where('status', 'pledged')->count(),
            'completed' => Donation::where('status', 'completed')->count(),
        ];

        $byStatus = Donation::select(
                'status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('status')
            ->get();

        $byFood = Donation::select(
                'food_type',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('food_type')
            ->orderByDesc('total')
            ->get();

        $donations = Donation::latest('date_posted')->get();

        return view('admin.reports-pdf', compact(
            'stats',
            'byStatus',
            'byFood',
            'donations'
        ));
    }
}
