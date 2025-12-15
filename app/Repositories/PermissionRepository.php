<?php

namespace App\Repositories;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionRepository
{
    /**
     * Crée plusieurs permissions.
     *
     * @param array $permissions Array de permissions à créer
     * @return array
     */
    public function create(array $permissions): array
    {
        $createdPermissions = [];

        

        foreach ($permissions as $permData) {
            // S'assurer que la clé 'name' existe
            if (!isset($permData['name'])) {
                throw new \InvalidArgumentException('Chaque permission doit avoir une clé "name".');
            }

            $createdPermissions[] = Permission::create([
                'name'       => $permData['name'],
                'guard_name' => $permData['guard_name'] ?? 'web',
                'description'=> $permData['description'] ?? null,
                'created_at' => $permData['created_at'] ?? now(),
                'updated_at' => $permData['updated_at'] ?? now(),
            ]);
        }

        
    }    
        /**
     * Récupère un rôle par son nom.
     */
    public function getRole(string $roleName)
    {
        return Role::where('name', $roleName)->first();
    }

    /**
     * Récupère un utilisateur par son ID.
     */
    public function getUser(int $userId)
    {
        $userModel = config('auth.providers.users.model');
        return $userModel::find($userId);
    }

    /**
     * Récupère les permissions par noms (guard 'web').
     */
    public function getPermissions(array $permissionNames)
    {
        return Permission::whereIn('name', $permissionNames)
            ->where('guard_name', 'web')
            ->get();
    }

    /**
     * Assigner des permissions à un rôle.
     */
    public function givePermissionsToRole($role, $permissions)
    {
        if ($role && $permissions) {
            $role->givePermissionTo($permissions);
        }
    }

    /**
     * Retirer des permissions d'un rôle.
     */
    public function revokePermissionsFromRole($role, $permissions)
    {
        if ($role && $permissions) {
            $role->revokePermissionTo($permissions);
        }
    }

    /**
     * Réinitialiser toutes les permissions d'un rôle.
     */
    public function resetPermissionsForRole($role)
    {
        if ($role) {
            $role->syncPermissions([]);
        }
    }

    /**
     * Assigner des permissions à un utilisateur.
     */
    public function givePermissionsToUser($user, $permissions)
    {
        if ($user && $permissions) {
            foreach ($permissions as $permission) {
                if (!$user->hasPermissionTo($permission)) {
                    $user->givePermissionTo($permission);
                }
            }
        }
    }

    /**
     * Retirer des permissions d'un utilisateur.
     */
    public function revokePermissionsFromUser($user, $permissions)
    {
        if ($user && $permissions) {
            foreach ($permissions as $permission) {
                if ($user->hasPermissionTo($permission)) {
                    $user->revokePermissionTo($permission);
                }
            }
        }
    }

    /**
     * Réinitialiser toutes les permissions d'un utilisateur.
     */
    public function resetPermissionsForUser($user)
    {
        if ($user) {
            $user->syncPermissions([]);
        }
    }



/**
     * Attribue un rôle à un utilisateur et remplace les anciens rôles
     *
     * @param User $user
     * @param string $roleName
     * @return void
     */
   public function assignRoleToUser(User $user, Role $role): void
   {
       $user->syncRoles([$role->name]); // remplace tous les rôles existants
   }
}