<?php

namespace App\Services;

use App\Repositories\Suplier\SuplierRepositoryInterface;

class SuplierService
{
    public function __construct(private SuplierRepositoryInterface $repository) {}

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function get(int $id)
    {
        return $this->repository->get($id);
    }

    public function delete(int $id)
    {
        return $this->repository->delete($id);
    }
}