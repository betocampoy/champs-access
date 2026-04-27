<?php

namespace BetoCampoy\Champs\Access;

final class ArrayPermissionProvider implements PermissionProviderInterface
{
    /**
     * @param array<string, array<string, array<string,bool>>> $matrix
     *
     * Expected structure:
     *
     * [
     *   'profile-admin' => [
     *      'users' => [
     *          'acessar' => true,
     *          'alterar' => true,
     *      ],
     *   ],
     * ]
     */
    public function __construct(
        private readonly array $matrix = []
    ) {
    }

    public function permissionsFor(
        AccessUserInterface $user,
        AccessResourceInterface $resource
    ): array {
        $profileId = $user->getAccessProfileId();
        $resourceKey = $resource->getAccessResourceKey();

        if ($profileId === null || $resourceKey === null) {
            return [];
        }

        return $this->matrix[(string) $profileId][$resourceKey] ?? [];
    }
}
