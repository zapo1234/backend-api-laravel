<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\ProductRepository;
use App\Helpers\ApiResponse;
use App\Models\Product;

class ProductController extends Controller
{
    protected ProductRepository $productRepo;

    public function __construct(ProductRepository $productRepo)
    {
        $this->productRepo = $productRepo;
    }

    /**
     * Créer un produit
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'price' => 'required|string',
            'stock' => 'required|string',
        ]);

        $product = $this->productRepo->create($request->all());

        return ApiResponse::success($product, 'Produit créé avec succès');
    }

    /**
     * Liste de tous les produits
     */
    public function index()
    {
        $products = $this->productRepo->getAll();
        return ApiResponse::success($products, 'Liste des produits');
    }

    /**
     * Afficher un produit par ID
     */
    public function show($id)
    {
        $product = $this->productRepo->findById($id);

        if (!$product) {
            return ApiResponse::error('Produit non trouvé', 404);
        }

        return ApiResponse::success($product, 'Produit trouvé');
    }

    /**
     * Mettre à jour un produit
     */
    public function update(Request $request, $id)
    {
        $product = $this->productRepo->findById($id);

        if (!$product) {
            return ApiResponse::error('Produit non trouvé', 404);
        }

        $request->validate([
            'name' => 'sometimes|string',
            'product_id' => 'sometimes|string|unique:products,product_id,' . $id,
            'category_name' => 'sometimes|string',
        ]);

        $updatedProduct = $this->productRepo->update($product, $request->all());

        return ApiResponse::success($updatedProduct, 'Produit mis à jour');
    }

    /**
     * Supprimer un produit
     */
    public function destroy($id)
    {
        $product = $this->productRepo->findById($id);

        if (!$product) {
            return ApiResponse::error('Produit non trouvé', 404);
        }

        $this->productRepo->delete($product);

        return ApiResponse::success(null, 'Produit supprimé');
    }
}
