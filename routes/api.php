<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PermissionController;
use Laravel\Socialite\Facades\Socialite;






// Inscription / signup
Route::post('/signup', [UserController::class, 'signup']);
// Login
Route::post('/login', [UserController::class, 'login']);
// Login
Route::get('/logins', [UserController::class, 'logins']);


Route::get('/auth/microsoft', function () {
    return Socialite::driver('microsoft')->redirect();
});

Route::get('/auth/microsoft/callback', function () {
    $microsoftUser = Socialite::driver('microsoft')->user();
    // Création ou récupération de l'utilisateur + token Sanctum
});



Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', function(Request $request){
        $request->user()->tokens()->delete();
        return response()->json(['message'=>'Déconnecté avec succès']);
    });


    
      
    // crud user.
       Route::get('/getAllUsers', [UserController::class, 'getAllUsers'])
      ->middleware('permission:view user')
      ->name('users.index');

      //name
      Route::post('/updateUser', [UserController::class, 'updateUser'])->middleware('permission: update user');
      Route::post('/deleteUsers', [UserController::class, 'deleteUsers'])->middleware('permission:delete user');

      // attribuer un role
        Route::post('/give/role', [PermissionController::class, 'giveRole']);

      // Route Permission !
      Route::post('/give/permission', [PermissionController::class, 'givePermission']);
      // donner une permission a un utilisateur
      Route::post('/give/user/permissions', [PermissionController::class, 'givePermissionsToUser']);
      // donner une permission  permission
      Route::post('/permission/list', [PermissionController::class, 'permissionList']);
     // Créer rôle admin et ses permissions dynamiques
      Route::post('/permissions/setup-admin', [PermissionController::class, 'create']);
     // Récupérer toutes les permissions (ou rôle admin)
      Route::get('/permissions', [PermissionController::class, 'index']);
      // supprimer delete un ou plus permission
      Route::delete('delete/permissions', [PermissionController::class, 'deletepermissions']);

    // Créer un produit → uniquement role avec 'create products'
    Route::post('/products', [ProductController::class, 'store'])
    ->middleware('permission:create products');
    // Voir les produits → role et supply avec 'view products'
    Route::get('/products', [ProductController::class, 'index'])
         ->middleware('permission:view products');
    // Modifier un produit → uniquement role avec 'update products'
    Route::put('/products/{id}', [ProductController::class, 'update'])
         ->middleware('permission:update products');
    // Supprimer un produit → par exemple uniquement role avec 'delete products'
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])
         ->middleware('permission:delete products');

         //
});
