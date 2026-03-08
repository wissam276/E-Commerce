<?php

namespace App\traits;

trait ModelHelpers
{
    public function matches(self $model): bool
    {
        return $this->id === $model->id;
    }
}
