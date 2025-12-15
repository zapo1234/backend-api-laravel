<?php

namespace App\Repositories\InvoiceModule;

interface InvoiceModuleRepositoryInterface
{
    public function create(array $data);
    public function update(int $id, array $data);
    public function get(int $id);
    public function delete(int $id);
}