<?php

namespace App\Repositories\Categorie;

interface CategorieRepositoryInterface
{
    public function create(array $data);
    public function update(int $id, array $data);
    public function get(int $id);
    public function delete(int $id);
}