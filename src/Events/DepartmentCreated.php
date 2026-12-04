<?php

declare(strict_types=1);

namespace Afree\Organisation\Events;

final readonly class DepartmentCreated
{
    public function __construct(public string $departmentId, public string $organizationId) {}
}
