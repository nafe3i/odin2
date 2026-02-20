<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class LinkPermissionChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public $link,
        public $user,
        public $newPermission
    ) {}

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Changement de permission sur un lien partagé')
            ->greeting('Bonjour ' . $notifiable->name)
            ->line($this->user->name . ' a modifié vos permissions sur le lien.')
            ->line('Titre: ' . $this->link->titre)
            ->line('Nouvelle permission: ' . $this->newPermission)
            ->action('Voir le lien', $this->link->url)
            ->line('Merci d\'utiliser notre application !');
    }

    public function toDatabase($notifiable)
    {
        return new DatabaseMessage([
            'message' => $this->user->name . ' a modifié vos permissions sur "' . $this->link->titre . '"',
            'link_id' => $this->link->id,
            'new_permission' => $this->newPermission,
            'changed_by' => $this->user->name
        ]);
    }
}
