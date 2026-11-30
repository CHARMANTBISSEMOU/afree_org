<?php

declare(strict_types=1);

namespace Afree\Organisation\Contracts;

use Illuminate\Http\UploadedFile;

interface StockageFichierOrganisation
{
    /** Stocke un logo validé et retourne l'identifiant de fichier du socle. */
    public function stockerLogo(UploadedFile $fichier): string;

    /** Retourne une URL temporaire ou publique autorisée par le socle. */
    public function url(string $identifiant): string;
}
