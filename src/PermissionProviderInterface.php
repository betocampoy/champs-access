<?php

namespace BetoCampoy\Champs\Access;

interface PermissionProviderInterface
{
    /**
     * Resolve permissions for a user against a resource.
     *
     * Expected return format:
     *
     * [
     *   'acessar' => true,
     *   'incluir' => false,
     *   'alterar' => true,
     * ]
     *
     * Unknown permissions may be omitted.
     *
     * @return array<string,bool>
     */
    public function permissionsFor(
        AccessUserInterface $user,
        AccessResourceInterface $resource
    ): array;
}
