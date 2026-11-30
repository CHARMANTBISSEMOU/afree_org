<?php

declare(strict_types=1);

namespace Afree\Organisation\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

final class MembreEquipe extends Model
{
    protected $table = 'org_membres_equipes';
    protected $guarded = ['id'];
    public const CREATED_AT = 'cree_le';
    public const UPDATED_AT = null;
}
