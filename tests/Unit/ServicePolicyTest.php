<?php

namespace Tests\Unit;

use App\Models\Pme;
use App\Models\Service;
use App\Models\User;
use PHPUnit\Framework\Attributes\DataProvider;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class ServicePolicyTest extends TestCase
{
    #[DataProvider('serviceActionsProvider')]
    public function test_a_pme_cannot_manage_another_pmes_service(string $action): void
    {
        $user = new User;
        $pme = new Pme;
        $pme->id = 1;
        $user->setRelation('pme', $pme);
        $service = new Service(['pme_id' => 2]);

        $this->assertFalse(Gate::forUser($user)->allows($action, $service));
    }

    #[DataProvider('serviceActionsProvider')]
    public function test_a_pme_can_manage_its_own_service(string $action): void
    {
        $user = new User;
        $pme = new Pme;
        $pme->id = 1;
        $user->setRelation('pme', $pme);
        $service = new Service(['pme_id' => 1]);

        $this->assertTrue(Gate::forUser($user)->allows($action, $service));
    }

    public static function serviceActionsProvider(): array
    {
        return [
            'update' => ['update'],
            'delete' => ['delete'],
            'duplicate' => ['duplicate'],
        ];
    }
}