<?php

namespace App\Policies;

use App\Models\Cv;
use App\Models\User;

class CvPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Cv $cv): bool
    {
        return $cv->user_id === $user->getKey();
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Cv $cv): bool
    {
        return $cv->user_id === $user->getKey();
    }

    public function delete(User $user, Cv $cv): bool
    {
        return $cv->user_id === $user->getKey();
    }

    public function deleteAny(User $user): bool
    {
        return true;
    }
}
