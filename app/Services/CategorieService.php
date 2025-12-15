<?php

namespace App\Services;

use App\Repositories\CategorieRepositoryInterface;

class CategorieService
{
    public function __construct(
        private CategorieRepositoryInterface $repository
    ) {}

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->repository->update($id, $data);
    }
}