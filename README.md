# Champs Access

Lightweight permission checker for PHP projects.

## Install

```bash
composer require betocampoy/champs-access
```

---

## Basic Usage

```php
use BetoCampoy\Champs\Access\AccessChecker;
use BetoCampoy\Champs\Access\ArrayPermissionProvider;
use BetoCampoy\Champs\Access\GenericUser;
use BetoCampoy\Champs\Access\GenericResource;
use BetoCampoy\Champs\Access\Permission;

$provider = new ArrayPermissionProvider([
    'admin' => [
        'users' => [
            Permission::ACCESS => true,
            Permission::CREATE => true,
            Permission::UPDATE => true,
            Permission::DELETE => true,
        ],
    ],
]);

$checker = new AccessChecker($provider);

$user = new GenericUser(1, 'admin');
$resource = new GenericResource('users', 'users');

$checker->can($user, $resource, Permission::UPDATE); // true
```

---

## Assert Access

```php
$checker->assertCan($user, $resource, Permission::DELETE);
```

Throws `AccessDeniedException`.

---

## Multiple Permissions

```php
$checker->canAny($user, $resource, [
    Permission::UPDATE,
    Permission::DELETE,
]);

$checker->canAll($user, $resource, [
    Permission::ACCESS,
    Permission::UPDATE,
]);
```

---

## Custom Provider

```php
use BetoCampoy\Champs\Access\PermissionProviderInterface;

final class DatabasePermissionProvider implements PermissionProviderInterface
{
    public function permissionsFor($user, $resource): array
    {
        return [
            'acessar' => true,
            'alterar' => true,
        ];
    }
}
```

---

## Recommended Architecture

Package responsibilities:

- permission rules
- access checking
- reusable interfaces

Application responsibilities:

- redirects
- flash messages
- JSON responses
- HTTP 403
- database queries
- framework integration
