<?php

namespace App\Jobs;

use App\Models\User;
use App\Mail\WeeklyDigestMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendWeeklyDigest implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

   public function handle()
{
    $users = \App\Models\User::all();
    // Считаем вещи, созданные за последние 7 дней
    $newThingsCount = \App\Models\Thing::where('created_at', '>=', now()->subDays(7))->count();

    foreach ($users as $user) {
        // Передаем в письмо и юзера, и количество вещей
        Mail::to($user->email)->send(new \App\Mail\WeeklyDigestMail($user, $newThingsCount));
    }
}
}
