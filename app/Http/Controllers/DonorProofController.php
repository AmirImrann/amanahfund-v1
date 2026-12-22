<?php

namespace App\Http\Controllers;

use App\Models\Proof;
use Illuminate\Http\Request;

class DonorProofController extends Controller
{
    public function index(Request $request)
    {
        $donor = $request->user();

        // Only authenticated donors may view this page.
        abort_unless($donor && $donor->role === 'Donor', 403);

        // Retrieve proofs associated with fund requests
        // connected to this donor's successful donations.
        $proofs = Proof::query()
            ->with([
                'fundRequest.category',
                'fundRequest.user',
            ])
            ->whereHas('fundRequest.centralFunds.donation', function ($query) use ($donor) {
                $query->where('user_id', $donor->user_id)
                    ->where('payment_status', 'Successful');
            })
            ->latest('uploaded_at')
            ->get();

        return view('donation.donation_proof', compact('proofs'));
    }
}
