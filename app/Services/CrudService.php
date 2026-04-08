<?php

namespace App\Services;

use App\Interface\CrudInterface;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use App\Services\ImageUploadService;


class CrudService implements CrudInterface
{
    public function __construct(
        private readonly ImageUploadService $imageService,
    )
    {}

    public function create(Model $model, array $data, User $user): Model
    {
        return DB::transaction(function () use ($model, $data, $user) {
            if ($model->isFillable('user_id')) {
                $data['user_id'] = $user->id;
            }

            $this->imageService->handleImageUpload($data);

            return $model->newQuery()->create($data)->refresh();
        });
    }

    public function update(Model $model, array $data, User $user): Model
    {
        return DB::transaction(function () use ($model, $data, $user) {
            $this->ensureOwnership($model, $user);

            $existingImage = $model->getAttribute('image');
            $this->imageService->handleImageUpload($data);

            if (array_key_exists('image', $data) && $data['image'] !== $existingImage) {
                $this->imageService->deleteImage($existingImage);
            }

            $model->update($data);

            return $model->refresh();
        });
    }

    public function delete(Model $model, User $user): void
    {
        DB::transaction(function () use ($model, $user) {
            $this->ensureOwnership($model, $user);
            $image = $model->getAttribute('image');
            $model->delete();
            $this->imageService->deleteImage($image);
        });
    }






    // Helper Methods


    /**
     * @throws AuthorizationException
     */
    protected function ensureOwnership(Model $model, User $user): void
    {
        if ($user->is_admin) {
            return;
        }

        $ownerId = $model->getAttribute('user_id');

        if ($ownerId && (int) $ownerId !== (int) $user->id) {
            throw new AuthorizationException('You are not allowed to modify this resource.');
        }
    }
}
