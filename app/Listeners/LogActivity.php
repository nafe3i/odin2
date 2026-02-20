<?php

namespace App\Listeners;

use App\Events\LinkCreated;
use App\Events\LinkUpdated;
use App\Events\LinkDeleted;
use App\Models\ActivityLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogActivity implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle($event)
    {
        $action = '';
        
        if ($event instanceof LinkCreated) {
            $action = 'created';
            $description = "Lien '{$event->link->titre}' créé";
        } elseif ($event instanceof LinkUpdated) {
            $action = 'updated';
            $description = "Lien '{$event->link->titre}' mis à jour";
        } elseif ($event instanceof LinkDeleted) {
            $action = 'deleted';
            $description = "Lien '{$event->link->titre}' supprimé";
        }

        ActivityLog::create([
            'user_id' => $event->user->id,
            'action' => $action,
            'subject_type' => get_class($event->link),
            'subject_id' => $event->link->id,
            'description' => $description
        ]);
    }
}
