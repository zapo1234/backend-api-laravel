<?php

namespace App\Repositories\InvoiceModule;

use App\Models\InvoiceModule;

class InvoiceModuleRepository implements InvoiceModuleRepositoryInterface
{
    public function create(array $data)
    {
        return InvoiceModule::create($data);
    }

    public function update(int $id, array $data)
    {
        $item = InvoiceModule::findOrFail($id);
        $item->update($data);
        return $item;
    }

    public function get(int $id)
    {
        return InvoiceModule::findOrFail($id);
    }

    public function delete(int $id)
    {
        $item = InvoiceModule::findOrFail($id);
        $item->delete();
        return true;
    }
}