<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\UserRepository;
use App\Helpers\ApiResponse;

class UserController extends Controller
{
    protected UserRepository $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function signup(Request $request)
    {
        
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|confirmed'
        ]);

        $user = $this->userRepo->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $token = $user->createToken('API Token')->plainTextToken;

        return ApiResponse::success([
            'user' => $user,
            'token' => $token
        ], 'Utilisateur créé avec succès');
    }

    /**
     * Login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]);

        $user = $this->userRepo->authenticate([
            'email' => $request->email,
            'password' => $request->password
        ]);

        if (!$user) {
            return ApiResponse::error('Identifiants invalides', 401);
        }

         $token = $user->createToken('API Token')->plainTextToken;
         // Masquer les relations lourdes
         $user->makeHidden(['roles', 'permissions']);
        // Récupérer roles + permissions avec ID
         $roles = $user->roles->map(fn($role) => ['id' => $role->id, 'name' => $role->name]);
         $permissions = $user->getAllPermissions()->map(fn($p) => ['id' => $p->id, 'name' => $p->name]);

         return ApiResponse::success([
            'user' => $user,
            'token' => $token,
             'roles' => $roles, // Rôles de l'utilisateur connecté
             'permissions' => $permissions, // Ses permissions
        ], 'Connexion réussie');
    }

   
    public function logout(Request $request)
    {
        $this->userRepo->logout($request->user());

        return ApiResponse::success(null, 'Déconnecté avec succès');
    }

    public function logins(){

        dd('zapo');
    }

  public function getAllUsers(Request $request)
  {
    $user = $request->user();

    // Si pas authentifié
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Non authentifié'
        ], 401);
    }

   try {
        $users = $this->userRepo->getAllUsers();
        return ApiResponse::success($users, 'Liste des utilisateurs récupérée avec succès.');
    } catch (\Exception $e) {
        return ApiResponse::error('Erreur lors de la récupération des utilisateurs.', 500);
    }
}


public function deleteUsers(Request $request, $id)
{
    // Vérifie la permission
    if (!$request->user()->can('delete user')) {
        abort(403, 'Vous n\'êtes pas autorisé à effectuer cette action.');
    }

    // Appel à ton repository pour supprimer l'utilisateur
    $deleted = $this->userRepository->delete($id);

    if ($deleted) {
        return response()->json([
            'message' => 'Utilisateur supprimé avec succès.'
        ], 200);
    }

    return response()->json([
        'message' => 'Impossible de supprimer l\'utilisateur.'
    ], 400);
}

}
