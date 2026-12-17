<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    // ---- لوحة الأدمن (فيلامنت) ----
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Listing $listing): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Listing $listing): bool
    {
        return false;
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    // ---- حساب المعلن على الموقع ----
    public function manage(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id;
    }

    public function markSold(User $user, Listing $listing): bool
    {
        return $user->isAdmin() || $user->id === $listing->user_id;
    }
}
