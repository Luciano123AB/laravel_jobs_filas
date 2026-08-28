<?php

namespace App\Jobs;

use App\Mail\PaymentEmail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class PaymentJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        private User $user
    )
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->attempts() === 3) {
            echo 'Tentativas esgotadas.';
            $this->release(5);
        }

        Mail::to($this->user->name, $this->user->name)->send(new PaymentEmail($this->user));
    }

    public function failed() {
        echo 'Falhou no job de enviar email.';
    }
}
