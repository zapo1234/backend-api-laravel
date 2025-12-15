<?php

namespace App\Repositories\Categorie;

use App\Models\Categorie;

class CategorieRepository implements CategorieRepositoryInterface
{
    public function create(array $data)
    {
        return Categorie::create($data);
    }

    public function update(int $id, array $data)
    {
        $item = Categorie::findOrFail($id);
        $item->update($data);
        return $item;
    }

    public function get(int $id)
    {
        return Categorie::findOrFail($id);
    }

    public function delete(int $id)
    {
        $item = Categorie::findOrFail($id);
        $item->delete();
        return true;
    }
}