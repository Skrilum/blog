<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateRandomExperience implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $userId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $userId)
    {
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        \Log::info('Job started for user ' . $this->userId);
        User::where('id', $this->userId)->update(['experience' => rand(1, 100)]);
        $user = User::find($this->userId);
        if ($user) {
            $old = $user->experience;
            $new = rand(1, 100);
            $user->experience = $new;
            $user->save();
            \Log::info("User {$this->userId} experience changed from {$old} to {$new}");
        } else {
            \Log::warning("User {$this->userId} not found");
        }
    }
}
