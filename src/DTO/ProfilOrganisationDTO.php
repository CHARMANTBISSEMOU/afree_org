<?php

declare(strict_types=1);

namespace Afree\Organisation\DTO;

final readonly class ProfilOrganisationDTO
{
    public function __construct(
        public ?string $id,
        public string $raisonSociale,
        public ?string $numeroIdentification,
        public ?string $adresse,
        public string $devise,
        public ?string $logoUrl,
    ) {}
}
