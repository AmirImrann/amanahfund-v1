<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Tabung;
use App\Models\DonationTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class DonorController extends Controller
{
    /**
     * Display the donor homepage.
     */
    public function index(Request $request)
    {
        $search = trim($request->query('search', ''));

        $organizations = Organization::query()
            ->where('status', 'Active')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('organization_name', 'like', "%{$search}%")
                        ->orWhere('organization_type', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('organization_name')
            ->paginate(9)
            ->withQueryString();

        $organizationCount = Organization::where('status', 'Active')->count();

        return view('donor.index', compact(
            'organizations',
            'organizationCount',
            'search'
        ));
    }

    /**
     * Display an organization's public details and active Tabungs.
     */
    public function show(Organization $organization)
    {
        abort_unless($organization->status === 'Active', 404);

        // Load all Tabungs belonging to this Organization.
        $organization->load('tabungs');

        // Only Active Tabungs can receive new donations.
        $tabungs = $organization->tabungs
            ->where('status', 'Active')
            ->values();

        // Load approved fund requests for transparency.
        $fundRequests = $organization->fundRequests()
            ->with('tabung')
            ->where('approval_status', 'Approved')
            ->orderByDesc('reviewed_at')
            ->get();

        // IMPORTANT: Pass $tabungs to the Organization details view.
        return view('donor.organizations.show', compact(
            'organization',
            'tabungs',
            'fundRequests'
        ));
    }

    /**
     * Display donor dashboard.
     */
    public function dashboard()
    {
        $userId = auth()->id();

        $donations = DonationTransaction::query()
            ->where('user_id', $userId)
            ->whereNotNull('paid_at');

        $totalDonated = (clone $donations)->sum('total_amount');
        $totalSlots = (clone $donations)->sum('slot_quantity');
        $totalTransactions = (clone $donations)->count();

        $recentDonations = (clone $donations)
            ->with('tabung.organization')
            ->latest('paid_at')
            ->take(5)
            ->get();

        return view('donor.dashboard', compact(
            'totalDonated',
            'totalSlots',
            'totalTransactions',
            'recentDonations'
        ));
    }

    /**
     * Display donation form with all active Tabungs.
     */
    public function donate(Organization $organization)
    {
        abort_unless(auth()->user()->role === 'Donor', 403);
        abort_unless($organization->status === 'Active', 404);

        $tabungs = Tabung::query()
            ->where('organization_id', $organization->organization_id)
            ->where('status', 'Active')
            ->orderBy('tabung_name')
            ->get();

        abort_if($tabungs->isEmpty(), 404, 'No active Tabungs are available.');

        return view('donor.donate', compact(
            'organization',
            'tabungs'
        ));
    }

    /**
     * Create Stripe Checkout Session for a selected Tabung.
     */
    public function createStripeCheckout(
        Request $request,
        Organization $organization
    ) {
        abort_unless(auth()->user()->role === 'Donor', 403);
        abort_unless($organization->status === 'Active', 404);

        $validated = $request->validate([
            'tabung_id' => [
                'required',
                'integer',
                'exists:tabungs,tabung_id',
            ],
            'slot_quantity' => [
                'required',
                'integer',
                'min:1',
                'max:1000',
            ],
        ]);

        // Verify that the selected Tabung belongs to this Organization
        // and is still accepting donations.
        $tabung = Tabung::query()
            ->where('tabung_id', $validated['tabung_id'])
            ->where('organization_id', $organization->organization_id)
            ->where('status', 'Active')
            ->first();

        if (!$tabung) {
            return redirect()
                ->route('donor.donate.create', $organization)
                ->withInput()
                ->with(
                    'error',
                    'The selected Tabung is unavailable. Please select another active Tabung.'
                );
        }

        $quantity = (int) $validated['slot_quantity'];
        $totalAmount = $quantity * 10;

        $transaction = DonationTransaction::create([
            'user_id' => auth()->id(),
            'tabung_id' => $tabung->tabung_id,
            'transaction_reference' => 'AF-' . strtoupper(Str::random(12)),
            'slot_quantity' => $quantity,
            'total_amount' => $totalAmount,
            'payment_method' => 'Stripe',
            'payment_status' => 'Pending',
            'payment_reference' => null,
            'is_anonymous' => false,
            'paid_at' => null,
        ]);

        try {
            $stripe = new \Stripe\StripeClient(
                config('services.stripe.secret')
            );

            $checkoutSession = $stripe->checkout->sessions->create([
                'mode' => 'payment',

                'line_items' => [[
                    'price_data' => [
                        'currency' => 'myr',
                        'product_data' => [
                            'name' => 'AmanahFund Donation Slots',
                            'description' =>
                                $organization->organization_name .
                                ' - ' . $tabung->tabung_name,
                        ],
                        'unit_amount' => 1000,
                    ],
                    'quantity' => $quantity,
                ]],

                'metadata' => [
                    'transaction_id' => (string) $transaction->transaction_id,
                    'transaction_reference' => $transaction->transaction_reference,
                    'organization_id' => (string) $organization->organization_id,
                    'tabung_id' => (string) $tabung->tabung_id,
                ],

                'success_url' => route('donor.stripe.success')
                    . '?session_id={CHECKOUT_SESSION_ID}',

                'cancel_url' => route('donor.stripe.cancel', [
                    'transaction_id' => $transaction->transaction_id,
                ]),
            ]);

            $transaction->update([
                'payment_reference' => $checkoutSession->id,
            ]);

            return redirect()->away($checkoutSession->url);

        } catch (\Throwable $e) {

            $transaction->update([
                'payment_status' => 'Failed',
            ]);

            Log::error('Stripe Checkout creation failed', [
                'transaction_id' => $transaction->transaction_id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('donor.donate.create', $organization)
                ->with('error', 'Unable to start payment. Please try again.');
        }
    }

    /**
     * Stripe success redirect.
     * The webhook remains responsible for confirming payment.
     */
    public function stripeSuccess(Request $request)
    {
        return view('donor.stripe-pending');
    }

    /**
     * Handle cancelled Stripe payment.
     */
    public function stripeCancel(Request $request)
    {
        $transaction = DonationTransaction::where(
            'transaction_id',
            $request->query('transaction_id')
        )
            ->where('user_id', auth()->id())
            ->first();

        if ($transaction && $transaction->payment_status === 'Pending') {
            $transaction->update([
                'payment_status' => 'Cancelled',
            ]);
        }

        return redirect()
            ->route('dashboard')
            ->with('error', 'Payment was cancelled. You can try again.');
    }

    /**
     * Display donor donation history.
     */
    public function myDonations()
    {
        abort_unless(auth()->user()->role === 'Donor', 403);

        $donations = DonationTransaction::with([
            'tabung.organization',
            'slots'
        ])
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        $totalDonated = DonationTransaction::where('user_id', auth()->id())
            ->whereNotNull('paid_at')
            ->sum('total_amount');

        $totalTransactions = DonationTransaction::where('user_id', auth()->id())
            ->whereNotNull('paid_at')
            ->count();

        $totalSlots = DonationTransaction::where('user_id', auth()->id())
            ->whereNotNull('paid_at')
            ->sum('slot_quantity');

        return view('donor.my-donations', compact(
            'donations',
            'totalDonated',
            'totalTransactions',
            'totalSlots'
        ));
    }

    /**
     * Display individual donation transaction details
     * with random fund allocation tracking.
     */
    public function donationDetails($transaction)
    {
        abort_unless(auth()->user()->role === 'Donor', 403);

        $donation = DonationTransaction::with([
            'tabung.organization',
            'slots.slotAllocation.fundAllocation.fundRequest'
        ])
            ->where('transaction_id', $transaction)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('donor.donation-details', compact('donation'));
    }
}
