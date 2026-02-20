<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class LinkSharedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public $link,
        public $sharedBy,
        public $permission
    ) {}

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Nouveau lien partagé avec vous')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line($this->sharedBy->name . ' a partagé un lien avec vous.')
            ->line('Titre: ' . $this->link->titre)
            ->action('Voir le lien', $this->link->url)
            ->line('Permission: ' . $this->permission)
            ->line('Merci d\'utiliser notre application !');
    }

    public function toDatabase($notifiable)
    {
        return new DatabaseMessage([
            'message' => $this->sharedBy->name . ' a partagé le lien "' . $this->link->titre . '" avec vous',
            'link_id' => $this->link->id,
            'permission' => $this->permission,
            'shared_by' => $this->sharedBy->name
        ]);
    }
}
