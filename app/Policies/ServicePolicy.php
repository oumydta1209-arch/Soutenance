<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function update(User $user, Service $service): bool
    {
        return $this->ownsService($user, $service);
    }

    public function delete(User $user, Service $service): bool
    {
        return $this->ownsService($user, $service);
    }

    public function duplicate(User $user, Service $service): bool
    {
        return $this->ownsService($user, $service);
    }

    protected function ownsService(User $user, Service $service): bool
    {
        return $user->pme?->id === $service->pme_id;
    }
}