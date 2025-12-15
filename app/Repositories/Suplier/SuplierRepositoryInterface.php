<?php

namespace App\Repositories\Suplier;

interface SuplierRepositoryInterface
{
    public function create(array $data);
    public function update(int $id, array $data);
    public function get(int $id);
    public function delete(int $id);
}