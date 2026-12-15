<?php

namespace App\Services;

use App\Mail\AppNotificationMail;
use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Record an in-app notification and, when the user has email
     * notifications enabled, also send it as email.
     */
    public function notify(User $user, string $type, string $title, string $message): AppNotification
    {
        $notification = AppNotification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'is_read' => false,
            'sent_via_email' => false,
        ]);

        if ($user->email_notifications_enabled) {
            try {
                Mail::to($user->email)->send(new AppNotificationMail($notification));
                $notification->sent_via_email = true;
                $notification->save();
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $notification;
    }
}
