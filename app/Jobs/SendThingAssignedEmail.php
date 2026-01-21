<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\ThingAssignedMail;

class SendThingAssignedEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $thing, $sender, $recipient, $amount, $place, $unit;

    public function __construct($thing, $sender, $recipient, $amount, $place, $unit)
    {
        $this->thing = $thing;
        $this->sender = $sender;
        $this->recipient = $recipient;
        $this->amount = $amount;
        $this->place = $place;
        $this->unit = $unit;
    }

    public function handle(): void
    {
        Mail::to($this->recipient->email)->send(new ThingAssignedMail(
            $this->thing,
            $this->sender,
            $this->recipient,
            $this->amount,
            $this->place,
            $this->unit
        ));
    }
}