<?php

namespace BetoCampoy\Champs\Access;

final class GenericResource implements AccessResourceInterface
{
    public function __construct(
        private readonly int|string $id,
        private readonly ?string $key = null
    ) {
    }

    public function getAccessResourceId(): int|string
    {
        return $this->id;
    }

    public function getAccessResourceKey(): ?string
    {
        return $this->key;
    }
}
