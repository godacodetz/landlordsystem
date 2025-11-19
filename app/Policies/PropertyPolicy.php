<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Property;

class PropertyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'landlord';
    }

    public function view(User $user, Property $property): bool
    {
        return $user->id === $property->landlord_id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'landlord';
    }

    public function update(User $user, Property $property): bool
    {
        return $user->id === $property->landlord_id;
    }

    public function delete(User $user, Property $property): bool
    {
        return $user->id === $property->landlord_id;
    }
}
