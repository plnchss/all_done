<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WeeklyDigestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $newThingsCount;

    // Принимаем данные здесь
    public function __construct($user, $newThingsCount)
    {
        $this->user = $user;
        $this->newThingsCount = $newThingsCount;
    }

    public function build()
    {
        return $this->subject('Еженедельный отчет по инвентарю')
                    ->view('weeklydigest'); 
    }
}