<?php

namespace BetoCampoy\Champs\Access;

final class AccessChecker
{
    public function __construct(
        private readonly PermissionProviderInterface $provider
    ) {
    }

    public function can(
        AccessUserInterface $user,
        AccessResourceInterface $resource,
        string $permission
    ): bool {
        Permission::assert($permission);

        $permissions = $this->provider->permissionsFor($user, $resource);

        return (bool) ($permissions[$permission] ?? false);
    }

    public function canAny(
        AccessUserInterface $user,
        AccessResourceInterface $resource,
        array $permissions
    ): bool {
        foreach ($permissions as $permission) {
            if ($this->can($user, $resource, (string) $permission)) {
                return true;
            }
        }

        return false;
    }

    public function canAll(
        AccessUserInterface $user,
        AccessResourceInterface $resource,
        array $permissions
    ): bool {
        foreach ($permissions as $permission) {
            if (!$this->can($user, $resource, (string) $permission)) {
                return false;
            }
        }

        return true;
    }

    public function canNone(
        AccessUserInterface $user,
        AccessResourceInterface $resource,
        array $permissions
    ): bool {
        return !$this->canAny($user, $resource, $permissions);
    }

    public function assertCan(
        AccessUserInterface $user,
        AccessResourceInterface $resource,
        string $permission
    ): void {
        if ($this->can($user, $resource, $permission)) {
            return;
        }

        throw AccessDeniedException::forPermission(
            $permission,
            $resource->getAccessResourceKey()
        );
    }

    public function assertCanAny(
        AccessUserInterface $user,
        AccessResourceInterface $resource,
        array $permissions
    ): void {
        if ($this->canAny($user, $resource, $permissions)) {
            return;
        }

        throw AccessDeniedException::forAny($permissions);
    }

    public function assertCanAll(
        AccessUserInterface $user,
        AccessResourceInterface $resource,
        array $permissions
    ): void {
        if ($this->canAll($user, $resource, $permissions)) {
            return;
        }

        throw AccessDeniedException::forAll($permissions);
    }
}
