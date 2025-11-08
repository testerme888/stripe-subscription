<?php

// app/Console/Commands/CheckSubscriptions.php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SubscriptionRequest;
use Carbon\Carbon;
use Mail;

class CheckSubscriptions extends Command
{
    protected $signature = 'subscriptions:check';
    protected $description = 'Check and notify users for expiring subscriptions';

    public function handle()
    {
        $subscriptions = SubscriptionRequest::where('status', 'paid')->get();

        foreach ($subscriptions as $sub) {
            if (Carbon::now()->diffInDays($sub->end_date, false) == 3) {
                // Send mail or SMS
                Mail::raw('Your subscription will expire in 3 days.', function ($msg) use ($sub) {
                    $msg->to($sub->user->email)->subject('Subscription Expiry Alert');
                });
            }

            if (Carbon::now()->gt($sub->end_date)) {
                $sub->status = 'expired';
                $sub->save();
            }
        }
    }
}
