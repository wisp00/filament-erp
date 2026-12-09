<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\OperationalExpense;
use Illuminate\Auth\Access\HandlesAuthorization;

class OperationalExpensePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:OperationalExpense');
    }

    public function view(AuthUser $authUser, OperationalExpense $operationalExpense): bool
    {
        return $authUser->can('View:OperationalExpense');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:OperationalExpense');
    }

    public function update(AuthUser $authUser, OperationalExpense $operationalExpense): bool
    {
        return $authUser->can('Update:OperationalExpense');
    }

    public function delete(AuthUser $authUser, OperationalExpense $operationalExpense): bool
    {
        return $authUser->can('Delete:OperationalExpense');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:OperationalExpense');
    }

    public function restore(AuthUser $authUser, OperationalExpense $operationalExpense): bool
    {
        return $authUser->can('Restore:OperationalExpense');
    }

    public function forceDelete(AuthUser $authUser, OperationalExpense $operationalExpense): bool
    {
        return $authUser->can('ForceDelete:OperationalExpense');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:OperationalExpense');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:OperationalExpense');
    }

    public function replicate(AuthUser $authUser, OperationalExpense $operationalExpense): bool
    {
        return $authUser->can('Replicate:OperationalExpense');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:OperationalExpense');
    }

}