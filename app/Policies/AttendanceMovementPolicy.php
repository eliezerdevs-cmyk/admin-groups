<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\AttendanceMovement;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class AttendanceMovementPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Attendance');
    }

    public function view(AuthUser $authUser, AttendanceMovement $movement): bool
    {
        return $authUser->can('View:Attendance');
    }

    public function update(AuthUser $authUser, AttendanceMovement $movement): bool
    {
        return $authUser->can('Update:Attendance');
    }

    public function delete(AuthUser $authUser, AttendanceMovement $movement): bool
    {
        return $authUser->can('Delete:Attendance');
    }
}
