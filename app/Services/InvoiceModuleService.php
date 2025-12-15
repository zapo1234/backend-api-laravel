<?php

namespace App\Services;

use App\Repositories\InvoiceModuleRepositoryInterface;

class InvoiceModuleService
{
    public function __construct(
        private InvoiceModuleRepositoryInterface $repository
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