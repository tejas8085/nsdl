<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DocumentReuploaded extends Notification
{
    use Queueable;

    public $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return ['database']; // or ['mail','database'] if you also want email
    }

    public function toArray($notifiable)
    {
        return [
            'document_id'   => $this->data['document_id'],
            'document_type' => $this->data['document_type'],
            'user_name'     => $this->data['user_name'],
        ];
    }
}
