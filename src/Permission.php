<?php

namespace BetoCampoy\Champs\Access;

final class Permission
{
    public const ACCESS = 'acessar';
    public const CREATE = 'incluir';
    public const UPDATE = 'alterar';
    public const DELETE = 'apagar';
    public const ACTIVATE = 'ativar';
    public const IMPORT = 'importar_dados';
    public const LINK = 'vincular';

    /**
     * @return array<string>
     */
    public static function all(): array
    {
        return [
            self::ACCESS,
            self::CREATE,
            self::UPDATE,
            self::DELETE,
            self::ACTIVATE,
            self::IMPORT,
            self::LINK,
        ];
    }

    public static function exists(string $permission): bool
    {
        return in_array($permission, self::all(), true);
    }

    public static function assert(string $permission): void
    {
        if (!self::exists($permission)) {
            throw new \InvalidArgumentException(
                sprintf('Invalid permission "%s".', $permission)
            );
        }
    }
}
