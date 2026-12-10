<?php

namespace Tests\Unit;

use App\Enums\UserRole;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserRoleTest extends TestCase
{
    public function test_manager_role_has_manager_label(): void
    {
        $this->assertSame('Manager', UserRole::Manager->label());
    }

    public function test_user_role_check_matches_manager_and_rejects_old_role_name(): void
    {
        $user = new User;
        $user->role = UserRole::Manager;

        $this->assertTrue($user->hasRole('manager'));
        $this->assertFalse($user->hasRole('beheerder'));
    }
}
