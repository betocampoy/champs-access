<?php

namespace BetoCampoy\Champs\Access;

interface AccessResourceInterface
{
    /**
     * Unique resource identifier.
     *
     * Examples:
     * - page id
     * - module id
     * - entity id
     * - slug
     */
    public function getAccessResourceId(): int|string;

    /**
     * Human/business key for the resource.
     *
     * Examples:
     * - shipping
     * - users
     * - fiscal-document
     * - customer-table
     *
     * Return null when not applicable.
     */
    public function getAccessResourceKey(): ?string;
}
