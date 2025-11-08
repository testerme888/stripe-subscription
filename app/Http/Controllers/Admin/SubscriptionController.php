<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SubscriptionRequest;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    /**
     * Show admin dashboard with all subscription requests.
     */
    public function index()
    {
        // Show all requests (approved, pending, paid)
        $requests = SubscriptionRequest::with('user','package')->orderBy('created_at', 'desc')->get();
        return view('admin.dashboard', compact('requests'));
    }

    /**
     * Show only pending requests
     */
    public function requests()
    {
        $requests = SubscriptionRequest::with(['user', 'package'])->where('status', 'pending')->orderBy('created_at', 'desc')->get();
        
        return view('admin.requests', compact('requests'));
    }

    /**
     * Approve a user's subscription request
     */
    public function approve(Request $request, $id)
    {
        $subRequest = SubscriptionRequest::findOrFail($id);

        // Validate input
        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        // Update subscription request
        $subRequest->final_price = $data['amount'];

        // Generate a verification code for user to pay
        $subRequest->verification_code = Str::upper(Str::random(6));

        // Set status to approved
        $subRequest->status = 'approved';
        $subRequest->save();

        return redirect()->back()->with('success', "Request approved. Verification code: {$subRequest->verification_code}");
    }
}
