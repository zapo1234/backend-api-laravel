<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    /**
     * Créer un nouvel utilisateur (signup)
     *
     * @param array $data Données brutes passées depuis le Controller
     * @return \App\Models\User
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Authentifier un utilisateur (login)
     *
     * @param array $data Données brutes passées depuis le Controller
     * @return \App\Models\User|null
     */
    public function authenticate(array $data): ?User
    {
        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return null;
        }

        return $user;
    }

    /**
     * Déconnecter un utilisateur en supprimant ses tokens
     *
     * @param \App\Models\User $user
     * @return void
     */
    public function logout(User $user): void
    {
        $user->tokens()->delete();
    }

    /**
     * Récupérer tous les utilisateurs avec leurs rôles (Spatie)
     *
     * @return \Illuminate\Support\Collection
     */
   public function getAllUsers()
   {
    return User::with('roles')
        ->select('id', 'name', 'email')
        ->get()
        ->map(function ($user) {
         // récupérer le premier rôle ou null
            $role = $user->roles->pluck('name')->first();

            return [
                'id'       => $user->id,
                'nom'      => $user->name,
                'email'    => $user->email,
                'role'     => $role ?? 'Aucun rôle',
            ];
        });
  }


  /**
 * Supprimer un utilisateur par son ID
 *
 * @param int $userId
 * @return bool true si supprimé, false sinon
 */
public function deleteById(int $userId): bool
{
    $user = User::find($userId);

    if (!$user) {
        return false; // utilisateur introuvable
    }

    return $user->delete();
}


}

