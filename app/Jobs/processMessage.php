<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class processMessage implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */

    public $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // echo 'how are you? '. $this->message;
        Log::info('hey, Baby'.$this->message);
    }
}
