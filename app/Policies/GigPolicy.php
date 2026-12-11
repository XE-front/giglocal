<?php

namespace App\Policies;

use App\Models\Gig;
use App\Models\User;

class GigPolicy
{
    /**
     * Only the owner of a gig may edit it.
     */
    public function update(User $user, Gig $gig): bool
    {
        return (int) $gig->user_id === (int) $user->id;
    }

    /**
     * Only the owner of a gig may delete it.
     */
    public function delete(User $user, Gig $gig): bool
    {
        return $this->update($user, $gig);
    }
}
