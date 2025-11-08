<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\SubscriptionRequest;
use Illuminate\Http\Request;
use Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        $packages = Package::all();
        return view('user.packages', compact('packages'));
    }

    public function requestPackage($id)
    {
        SubscriptionRequest::create([
            'user_id' => Auth::id(),
            'package_id' => $id,
        ]);
        return back()->with('success', 'Request sent to admin.');
    }

    public function dashboard()
    {
        $requests = SubscriptionRequest::where('user_id', Auth::id())->get();
        return view('user.dashboard', compact('requests'));
    }
}
