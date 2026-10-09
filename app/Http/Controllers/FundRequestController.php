<?php

namespace App\Http\Controllers;

use App\Models\FundRequest;
use Illuminate\Http\Request;

class FundRequestController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,category_id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'amount_requested' => 'required|numeric|min:0.01',
        ]);

        $fundRequest = FundRequest::create([
            'category_id' => $validated['category_id'],
            'user_id' => $request->user()->user_id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'amount_requested' => $validated['amount_requested'],
            'approval_status' => 'Pending',
            'request_date' => now(),
        ]);

        return response()->json([
            'message' => 'Fund request submitted successfully.',
            'data' => $fundRequest,
        ], 201);
    }
}
