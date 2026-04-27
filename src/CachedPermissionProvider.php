<?php

namespace BetoCampoy\Champs\Access;

final class CachedPermissionProvider implements PermissionProviderInterface
{
    /**
     * @var array<string,array<string,bool>>
     */
    private array $cache = [];

    public function __construct(
        private readonly PermissionProviderInterface $provider
    ) {
    }

    public function permissionsFor(
        AccessUserInterface $user,
        AccessResourceInterface $resource
    ): array {
        $key = $this->buildCacheKey($user, $resource);

        if (isset($this->cache[$key])) {
            return $this->cache[$key];
        }

        return $this->cache[$key] = $this->provider->permissionsFor(
            $user,
            $resource
        );
    }

    public function clear(): void
    {
        $this->cache = [];
    }

    private function buildCacheKey(
        AccessUserInterface $user,
        AccessResourceInterface $resource
    ): string {
        return implode(':', [
            (string) $user->getAccessUserId(),
            (string) ($user->getAccessProfileId() ?? 'null'),
            (string) $resource->getAccessResourceId(),
            (string) ($resource->getAccessResourceKey() ?? 'null'),
        ]);
    }
}
