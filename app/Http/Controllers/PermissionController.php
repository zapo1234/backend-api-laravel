<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;
use App\Repositories\PermissionRepository;
use App\Services\PermissionService;
// En haut du fichier, ajoute ceci :
use Illuminate\Support\Facades\Validator;


class PermissionController extends Controller
{

  protected PermissionRepository $permissionRepo;
  protected PermissionService $permissionService;

    public function __construct(PermissionRepository $permissionRepo, PermissionService $permissionService)
    {
        $this->permissionRepo = $permissionRepo;
        $this->permissionService = $permissionService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
   {
      // Récupérer tous les modèles envoyés
       $models = $request->all(); // $models = [{ model: 'product' }, { model: 'supplier' }]
      // Utilisateur connecté
       $user = $request->user(); 
        // Vérifier le rôle
      $role = $user->getRoleNames()->first();
      if ($role !== 'admin') {
          return response()->json([
            'message' => 'Non autorisé'
          ], 401);
      }

      $permissions = [];

     foreach ($models as $item) {
        $model = $item['model'];

        // Définition des actions avec phrases lisibles
        $actions = [
            'create' => "Ajouter un $model",
            'view'   => "Voir un $model",
            'update' => "Modifier un $model",
            'delete' => "Supprimer un $model",
        ];

        foreach ($actions as $action => $description) {
            $permissions[] = [
                'name'        => strtolower("$action $model"), // ex: create product
                'guard_name'  => 'web',                        // guard pour l'API
                'description' => $description,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }
    }

    // Appel au repository pour créer les permissions
    $createdPermissions = $this->permissionRepo->create($permissions);

    // Retourner la réponse
    return ApiResponse::success(
        $createdPermissions,
        'Permissions créées avec succès'
    );
}


 public function givePermission(Request $request) {
    // Valider les données reçues
    $data = $request->validate([
        'role'        => 'required|string|exists:roles,name',
        'permissions' => 'required|array',                   // tableau de permissions
        'permissions.*' => 'string|exists:permissions,name', // chaque permission doit exister
    ]);


    try {
        // Utiliser le service injecté pour lier toutes les permissions au rôle
        $this->permissionService->assignPermissionsToRole($data['permissions'], $data['role']);

        // Retourner la réponse via ton ApiResponse
        return ApiResponse::success([
            'message' => "Permissions accordées au rôle",
            
        ]);

    } catch (\Exception $e) {
        // Retourner une erreur via ton ApiResponse
        return ApiResponse::error(
            "Impossible de donner les permissions.",
            500,
            $e->getMessage()
        );
    }
}

public function givePermissionsToUser(Request $request)
{
    // Valider les données reçues
    $data = $request->validate([
        'user_id'        => 'required|integer|exists:users,id',
        'permissions'    => 'required|array',                   // tableau de permissions
        'permissions.*'  => 'string|exists:permissions,name',   // chaque permission doit exister
    ]);

    try {

        // Appeler le service pour attribuer les permissions à l'utilisateur
        $this->permissionService->assignPermissionsToUser(
            $data['user_id'],
            $data['permissions']
        );

        // Retourner une réponse propre via ApiResponse
        return ApiResponse::success([
            'message' => "Permissions accordées à l'utilisateur",
        ]);

    } catch (\Exception $e) {

        return ApiResponse::error(
            "Impossible de donner les permissions à l'utilisateur.",
            500,
            $e->getMessage()
        );
    }
}

public function deletepermissions(Request $request)
{
    $userId = $request->input('user_id');
    $permissions = $request->input('permissions'); // TABLEAU
    $user = $request->user();

    // Vérification des rôles
    if ($user->getRoleNames()->first() !== 'admin') {
        return response()->json(['error' => 'Action interdite'], 403);
    }

    // Vérifier que permissions est bien un tableau
    if (!is_array($permissions) || empty($permissions)) {
        return response()->json(['error' => 'Aucune permission fournie'], 400);
    }

    try {

        // Envoie DIRECT du tableau au service Spatie
        $this->permissionService->removePermissionsFromUser($userId, $permissions);

        return response()->json(['message' => 'Permissions supprimées avec succès'], 200);

    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTrace()
        ], 400);
    }
}


  /**
     * Attribue ou modifie le rôle d'un utilisateur.
     *
     * @param Request $request
     * @return JsonResponse
     */

    public function giveRole(Request $request) {
    $validator = Validator::make($request->all(), [
        'user_id' => 'required|integer|exists:users,id',
        'role' => 'required|string|in:admin,manager,supply', // <-- vérifie ces valeurs
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    $userId = $request->input('user_id');
    $role = $request->input('role');

    $this->permissionService->assignOrUpdateUserRole($userId, $role);

    return response()->json(['success' => true, 'message' => 'Role assigned successfully']);
}
    


 /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        //
    }
}
