<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository
{
    /**
     * Crée un nouveau produit.
     *
     * @param array $data Données du produit ['name' => ..., 'product_id' => ..., 'category_name' => ...]
     * @return Product Le produit créé
     */
    public function create(array $data): Product
    {
        return Product::create($data);
    }

    public function getData(array $data) {

           return $this->$data;
           if(count($data)) {

               if(count($permission)!=0) {
                  $this->create($data);

                  if(count($data)) {
                    
                  }
               }
           }
    }

    /**
     * Récupère tous les produits.
     *
     * @return \Illuminate\Database\Eloquent\Collection Collection de produits
     */
    public function getAll()
    {
        return Product::all();
    }

    /**
     * Récupère un produit par son ID.
     *
     * @param int $id ID du produit
     * @return Product|null Le produit trouvé ou null si inexistant
     */
    public function findById(int $id): ?Product
    {
        return Product::find($id);
    }

    /**
     * Met à jour un produit existant.
     *
     * @param Product $product Produit à mettre à jour
     * @param array $data Données de mise à jour
     * @return Product Le produit mis à jour
     */
    public function update(Product $product, array $data): Product
    {
        $product->update($data);
        return $product;
    }

    /**
     * Supprime un produit.
     *
     * @param Product $product Produit à supprimer
     * @return bool|null True si supprimé, false sinon
     */
    public function delete(Product $product): ?bool
    {
        return $product->delete();
    }
}
