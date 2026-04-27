<?php

namespace BetoCampoy\Champs\Access;

final class GenericUser implements AccessUserInterface
{
    public function __construct(
        private readonly int|string $id,
        private readonly int|string|null $profileId = null
    ) {
    }

    public function getAccessUserId(): int|string
    {
        return $this->id;
    }

    public function getAccessProfileId(): int|string|null
    {
        return $this->profileId;
    }
}
