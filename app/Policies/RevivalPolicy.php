<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Revival;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Foundation\Auth\User as AuthUser;

class RevivalPolicy
{
    use HandlesAuthorization;

    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Revival');
    }

    public function view(AuthUser $authUser, Revival $revival): bool
    {
        return $authUser->can('View:Revival');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Revival');
    }

    public function update(AuthUser $authUser, Revival $revival): bool
    {
        return $authUser->can('Update:Revival');
    }

    public function delete(AuthUser $authUser, Revival $revival): bool
    {
        return $authUser->can('Delete:Revival');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Revival');
    }

    public function restore(AuthUser $authUser, Revival $revival): bool
    {
        return $authUser->can('Restore:Revival');
    }

    public function forceDelete(AuthUser $authUser, Revival $revival): bool
    {
        return $authUser->can('ForceDelete:Revival');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Revival');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Revival');
    }

    public function replicate(AuthUser $authUser, Revival $revival): bool
    {
        return $authUser->can('Replicate:Revival');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Revival');
    }
}
