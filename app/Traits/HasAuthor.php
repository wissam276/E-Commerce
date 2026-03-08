<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait HasAuthor
{
    public function author(): User
    {
        return $this->authorRelation;
    }

    public function authorRelation(): BelongsTo
    {
        return $this->BelongsTo(User::class, 'Author_id');
    }

    public function isAuthoredBy(User $user): bool
    {
        return $this->Author()->matches($user);
    }

    public function authoredBy(User $author)
    {
        return $this->authorRelation()->associate($author);
    }
}
