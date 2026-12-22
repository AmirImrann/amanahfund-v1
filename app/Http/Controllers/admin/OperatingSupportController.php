<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OperatingSupportTransaction;
use App\Models\PlatformFinancialLedger;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OperatingSupportController extends Controller
{
    /**
     * Operating Support dashboard.
     */
    public function index()
    {
        $totalSupport = OperatingSupportTransaction::where(
            'payment_status',
            'Success'
        )->sum('amount');

        $totalTransactions = OperatingSupportTransaction::count();

        $successfulTransactions = OperatingSupportTransaction::where(
            'payment_status',
            'Success'
        )->count();

        $pendingTransactions = OperatingSupportTransaction::where(
            'payment_status',
            'Pending'
        )->count();

        $recentTransactions = OperatingSupportTransaction::with('supporter')
            ->latest()
            ->take(10)
            ->get();

        $recentLedgerEntries = PlatformFinancialLedger::latest('created_at')
            ->take(10)
            ->get();

        return view('administrator.operating-support.index', compact(
            'totalSupport',
            'totalTransactions',
            'successfulTransactions',
            'pendingTransactions',
            'recentTransactions',
            'recentLedgerEntries'
        ));
    }

    /**
     * Display all Operating Support transactions.
     */
    public function transactions(Request $request)
    {
        $search = trim($request->query('search', ''));
        $status = $request->query('status', '');

        $transactions = OperatingSupportTransaction::with('supporter')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('transaction_code', 'like', "%{$search}%")
                        ->orWhere('supporter_name', 'like', "%{$search}%")
                        ->orWhere('supporter_email', 'like', "%{$search}%")
                        ->orWhere('payment_reference', 'like', "%{$search}%");
                });
            })
            ->when(
                in_array($status, ['Pending', 'Success', 'Failed'], true),
                function ($query) use ($status) {
                    $query->where('payment_status', $status);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('administrator.operating-support.transactions', compact(
            'transactions',
            'search',
            'status'
        ));
    }

    /**
     * Display the Platform Financial Ledger.
     */
    public function ledger(Request $request)
    {
        $entryType = $request->query('entry_type', '');
        $referenceType = $request->query('reference_type', '');

        $ledgerEntries = PlatformFinancialLedger::query()
            ->when(
                in_array($entryType, ['Credit', 'Debit'], true),
                function ($query) use ($entryType) {
                    $query->where('entry_type', $entryType);
                }
            )
            ->when($referenceType !== '', function ($query) use ($referenceType) {
                $query->where('reference_type', $referenceType);
            })
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        $totalCredits = PlatformFinancialLedger::where(
            'entry_type',
            'Credit'
        )->sum('amount');

        $totalDebits = PlatformFinancialLedger::where(
            'entry_type',
            'Debit'
        )->sum('amount');

        return view('administrator.operating-support.ledger', compact(
            'ledgerEntries',
            'entryType',
            'referenceType',
            'totalCredits',
            'totalDebits'
        ));
    }

    /**
     * Display Operating Support settings.
     */
    public function settings()
    {
        $settings = PlatformSetting::first();

        return view('administrator.operating-support.settings', compact(
            'settings'
        ));
    }

    /**
     * Update Operating Support settings.
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'fixed_support_enabled' => ['required', 'boolean'],
            'fixed_support_amount' => [
                'required',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],
            'percentage_support_enabled' => ['required', 'boolean'],
            'percentage_support_rate' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'direct_support_enabled' => ['required', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $settings = PlatformSetting::query()
                ->lockForUpdate()
                ->first();

            if (!$settings) {
                $settings = new PlatformSetting();
            }

            $settings->fill([
                'fixed_support_enabled' =>
                    (bool) $validated['fixed_support_enabled'],

                'fixed_support_amount' =>
                    $validated['fixed_support_amount'],

                'percentage_support_enabled' =>
                    (bool) $validated['percentage_support_enabled'],

                'percentage_support_rate' =>
                    $validated['percentage_support_rate'],

                'direct_support_enabled' =>
                    (bool) $validated['direct_support_enabled'],

                'updated_by' => $request->user()->user_id,
            ]);

            // Preserve legacy support_mode and support_amount values.
            // They are not currently used by the donor checkout logic.
            $settings->save();
        });

        return redirect()
            ->route('admin.operating-support.settings')
            ->with('success', 'Operating Support settings updated successfully.');
    }
}
