<?php

namespace Modules\Favorite\Contracts;

use Illuminate\Database\Eloquent\ModelNotFoundException;

interface FavoriteInterface
{

    public function  toggle(int $modelID);
    public function getAll();
    public function validate(string $modelUUID): int|ModelNotFoundException;
    public function toJson(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection;
}