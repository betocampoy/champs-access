<?php

namespace BetoCampoy\Champs\Access;

final class AccessDeniedException extends \RuntimeException
{
    public static function forPermission(
        string $permission,
        ?string $resource = null
    ): self {
        $message = sprintf(
            'Access denied for permission "%s"%s.',
            $permission,
            $resource ? sprintf(' on resource "%s"', $resource) : ''
        );

        return new self($message);
    }

    public static function forAny(array $permissions): self
    {
        return new self(
            sprintf(
                'Access denied. Requires at least one of: %s.',
                implode(', ', $permissions)
            )
        );
    }

    public static function forAll(array $permissions): self
    {
        return new self(
            sprintf(
                'Access denied. Requires all permissions: %s.',
                implode(', ', $permissions)
            )
        );
    }
}
