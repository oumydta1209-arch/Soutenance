<?php

namespace App\Notifications;

use App\Models\ServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ServiceRequestNotification extends Notification
{
    use Queueable;

    protected ServiceRequest $serviceRequest;
    protected string $message;
    protected string $type; // 'new_request' or 'status_update'

    public function __construct(ServiceRequest $serviceRequest, string $message, string $type = 'new_request')
    {
        $this->serviceRequest = $serviceRequest;
        $this->message = $message;
        $this->type = $type;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'service_request_id' => $this->serviceRequest->id,
            'status' => $this->serviceRequest->status,
            'message' => $this->message,
            'name' => $this->type === 'new_request' ? $this->serviceRequest->user->name : $this->serviceRequest->pme->company_name,
            'type' => $this->type,
        ];
    }
}

