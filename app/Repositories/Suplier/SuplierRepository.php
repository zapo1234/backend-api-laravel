<?php

namespace App\Repositories\Suplier;

use App\Models\Suplier;

class SuplierRepository implements SuplierRepositoryInterface
{
    public function create(array $data)
    {
        return Suplier::create($data);
    }

    public function update(int $id, array $data)
    {
        $item = Suplier::findOrFail($id);
        $item->update($data);
        return $item;
    }

    public function get(int $id)
    {
        return Suplier::findOrFail($id);
    }

    public function delete(int $id)
    {
        $item = Suplier::findOrFail($id);
        $item->delete();
        return true;
    }
}