<?php

namespace App\Jobs;

use App\Events\UserActionEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessUserAction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $username;
    public string $action;
    public string $module;

    public function __construct(string $username, string $action, string $module)
    {
        $this->username = $username;
        $this->action = $action;
        $this->module = $module;
    }

    public function handle(): void
    {
        event(new UserActionEvent($this->username, $this->action, $this->module));
    }
}
