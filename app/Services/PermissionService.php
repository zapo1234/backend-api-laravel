<?php
namespace App\Services;

use App\Repositories\PermissionRepository;

class PermissionService
{
    protected PermissionRepository $repo;

    /**
     * PermissionService constructor.
     *
     * @param PermissionRepository $repo
     */
    public function __construct(PermissionRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Assigne une permission unique à un rôle.
     *
     * @param string $permissionName Nom de la permission
     * @param string $roleName Nom du rôle
     */
    public function assignPermissionToRole(string $permissionName, string $roleName): void
    {
        $role = $this->repo->getRole($roleName);
        $permission = $this->repo->getPermissions([$permissionName])->first();

        $this->repo->givePermissionsToRole($role, $permission);
    }

    /**
     * Assigne plusieurs permissions à un rôle.
     *
     * @param array $permissionNames Liste des noms de permissions
     * @param string $roleName Nom du rôle
     */
    public function assignPermissionsToRole(array $permissionNames, string $roleName): void
    {
        $role = $this->repo->getRole($roleName);
        $permissions = $this->repo->getPermissions($permissionNames);

        $this->repo->givePermissionsToRole($role, $permissions);
    }

    /**
     * Assigne plusieurs permissions directement à un utilisateur.
     *
     * @param int $userId ID de l'utilisateur
     * @param array $permissionNames Liste des noms de permissions
     */
    public function assignPermissionsToUser(int $userId, array $permissionNames): void
    {
        $user = $this->repo->getUser($userId);
        $permissions = $this->repo->getPermissions($permissionNames);

        $this->repo->givePermissionsToUser($user, $permissions);
    }

    /**
     * Supprime une permission unique d'un rôle.
     *
     * @param string $permissionName Nom de la permission
     * @param string $roleName Nom du rôle
     */
    public function removePermissionFromRole(string $permissionName, string $roleName): void
    {
        $role = $this->repo->getRole($roleName);
        $permission = $this->repo->getPermissions([$permissionName])->first();

        $this->repo->revokePermissionsFromRole($role, $permission);
    }

    /**
     * Supprime plusieurs permissions d'un rôle.
     *
     * @param array $permissionNames Liste des noms de permissions
     * @param string $roleName Nom du rôle
     */
    public function removePermissionsFromRole(array $permissionNames, string $roleName): void
    {
        $role = $this->repo->getRole($roleName);
        $permissions = $this->repo->getPermissions($permissionNames);

        $this->repo->revokePermissionsFromRole($role, $permissions);
    }

    /**
     * Supprime une permission unique d'un utilisateur.
     *
     * @param int $userId ID de l'utilisateur
     * @param string $permissionName Nom de la permission
     */
    public function removePermissionFromUser(int $userId, string $permissionName): void
    {
        $user = $this->repo->getUser($userId);
        $permission = $this->repo->getPermissions([$permissionName])->first();

        $this->repo->revokePermissionsFromUser($user, $permission);
    }

    /**
     * Supprime plusieurs permissions d'un utilisateur.
     *
     * @param int $userId ID de l'utilisateur
     * @param array $permissionNames Liste des noms de permissions
     */
    public function removePermissionsFromUser(int $userId, array $permissionNames): void
    {
        $user = $this->repo->getUser($userId);
        $permissions = $this->repo->getPermissions($permissionNames);

        $this->repo->revokePermissionsFromUser($user, $permissions);
    }

    /**
     * Supprime toutes les permissions d'un rôle.
     *
     * @param string $roleName Nom du rôle
     */
    public function resetPermissionsForRole(string $roleName): void
    {
        $role = $this->repo->getRole($roleName);
        $this->repo->resetPermissionsForRole($role);
    }

    /**
     * Supprime toutes les permissions d'un utilisateur.
     *
     * @param int $userId ID de l'utilisateur
     */
    public function resetPermissionsForUser(int $userId): void
    {
        $user = $this->repo->getUser($userId);
        $this->repo->resetPermissionsForUser($user);
    }

 
/**
 * Attribue ou modifie le rôle d'un utilisateur.
 *
 * @param int $userId ID de l'utilisateur
 * @param string $roleName Nom du rôle à attribuer
 */
public function assignOrUpdateUserRole(int $userId, string $roleName): void
{
    $user = $this->repo->getUser($userId); // App\Models\User
    $role = $this->repo->getRole($roleName); // Spatie\Permission\Models\Role

    // Supprime tous les rôles existants et assigne le nouveau
    $user->syncRoles([$role->name]);
}


}
