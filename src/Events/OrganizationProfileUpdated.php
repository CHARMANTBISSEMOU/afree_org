<?php

declare(strict_types=1);

namespace Afree\Organisation\Events;

final readonly class OrganizationProfileUpdated
{
    public function __construct(public string $organizationId) {}
}
