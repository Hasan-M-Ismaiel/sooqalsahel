<?php

namespace App\Policies;

use App\Models\Banner;
use App\Models\User;

class BannerPolicy
{
    // ---- لوحة الأدمن ----
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, Banner $banner): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Banner $banner): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Banner $banner): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    // ---- حساب الشركة على الموقع ----
    public function manage(User $user, Banner $banner): bool
    {
        return $banner->company->user_id === $user->id;
    }
}