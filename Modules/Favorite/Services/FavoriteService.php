<?php

namespace Modules\Favorite\Services;

use Modules\Favorite\Contracts\FavoriteInterface;

class FavoriteService
{
    public function __construct(private FavoriteInterface $favoriteService)
    {
    }
    public function validate(string $modelUUID)
    {
        return $this->favoriteService->validate($modelUUID);
    }
    public function toggle(int $modelUUID)
    {
        return $this->favoriteService->toggle($modelUUID);
    }
    public function getAll()
    {
        return $this->favoriteService->toJson();
    }
}