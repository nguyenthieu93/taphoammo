<?php

namespace App\Notifications;

use App\Helpers\CommonHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class GeneralNotification extends Notification implements ShouldBroadcast, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 60 * 1; // 10 minutes

    public int $backoff = 60;

    public array $data_notification;

    public function __construct(private string $title, private string $content, private string $icon = 'success', private string $href = '#', private array $data = [])
    {
        $this->data_notification = CommonHelper::getDataNotification(
            $this->title,
            $this->content,
            $this->icon,
            $this->href,
            $this->data
        );
        $this->onQueue('notification');
    }

    public function via($notifiable): array
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable): array
    {
        return $this->data_notification;
    }

    public function toArray($notifiable): array
    {
        return $this->data_notification;
    }

    public function toBroadcast($notifiable): BroadcastMessage
    {
        return (new BroadcastMessage($this->data_notification))->onConnection('sync');
    }
}
