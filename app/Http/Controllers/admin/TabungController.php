<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tabung;
use App\Models\DonationTransaction;
use App\Models\FundAllocation;
use Illuminate\Http\Request;

class TabungController extends Controller
{
    /**
     * Display the Tabung Management overview.
     */
    public function index(Request $request)
    {
        // Count only successful and paid donations.
        // Support both current and legacy payment status values.
        $totalDonations = DonationTransaction::whereIn(
            'payment_status',
            ['Successful', 'Success']
        )
            ->whereNotNull('paid_at')
            ->sum('total_amount');

        // Count actual allocations, not merely approved requests.
        $totalAllocated = FundAllocation::sum('allocated_amount');

        // Available funds = successful donations - actual allocations.
        $availableBalance = (float) $totalDonations
            - (float) $totalAllocated;

        $totalTabungs = Tabung::count();

        $search = trim($request->query('search', ''));

        $tabungs = Tabung::with([
            'organization',
            'organization.user',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($searchQuery) use ($search) {

                    // Search by Tabung name.
                    $searchQuery->where(
                        'tabung_name',
                        'like',
                        "%{$search}%"
                    )

                    // Also search by organization details.
                    ->orWhereHas('organization', function ($orgQuery) use ($search) {
                        $orgQuery->where(
                            'organization_name',
                            'like',
                            "%{$search}%"
                        )
                            ->orWhere(
                                'registration_no',
                                'like',
                                "%{$search}%"
                            );
                    });
                });
            })
            ->orderByDesc('tabung_id')
            ->paginate(10)
            ->withQueryString();

        return view('administrator.tabungs.index', compact(
            'totalDonations',
            'totalAllocated',
            'availableBalance',
            'totalTabungs',
            'tabungs',
            'search'
        ));
    }

    /**
     * Display an individual Tabung and its financial history.
     */
    public function show(Tabung $tabung)
    {
        $tabung->load([
            'organization',
            'organization.user',
            'donationTransactions.donor',
            'fundAllocations.fundRequest',
            'ledgerEntries.donationTransaction',
            'ledgerEntries.fundAllocation',
        ]);

        // Successful donations only.
        $donationCount = $tabung->donationTransactions()
            ->whereIn('payment_status', ['Successful', 'Success'])
            ->whereNotNull('paid_at')
            ->count();

        // Actual allocation records.
        $allocationCount = $tabung->fundAllocations()->count();

        return view('administrator.tabungs.show', compact(
            'tabung',
            'donationCount',
            'allocationCount'
        ));
    }
}
