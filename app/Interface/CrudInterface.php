<?php

namespace App\Interface;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

interface CrudInterface
{
    //
    public function create(Model $model, array $data, User $user): Model;

    public function update(Model $model, array $data, User $user): Model;

    public function delete(Model $model, User $user): void;
}
