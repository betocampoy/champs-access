<?php

namespace BetoCampoy\Champs\Access;

interface AccessUserInterface
{
    /**
     * Unique user identifier.
     *
     * Examples:
     * - database id
     * - uuid
     * - external auth id
     */
    public function getAccessUserId(): int|string;

    /**
     * Optional profile/role/group identifier used by ACL providers.
     *
     * Examples:
     * - role id
     * - profile id
     * - access level id
     *
     * Return null when not applicable.
     */
    public function getAccessProfileId(): int|string|null;
}
