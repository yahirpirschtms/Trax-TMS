<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserActionEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $username;
    public string $action;
    public string $module;
    public string $timestamp;

    public function __construct(string $username, string $action, string $module)
    {
        $this->username = $username;
        $this->action = $action;
        $this->module = $module;
        $this->timestamp = now()->toIso8601String();
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('macromigration-actions'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'user.action';
    }
}
