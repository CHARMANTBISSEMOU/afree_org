<?php

declare(strict_types=1);

namespace Afree\Organisation\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Equipe extends Model
{
    protected $table = 'org_equipes';
    protected $guarded = ['id'];
    public const CREATED_AT = 'cree_le';
    public const UPDATED_AT = 'modifie_le';
    public function membres(): HasMany { return $this->hasMany(MembreEquipe::class, 'equipe_id')->whereColumn('org_membres_equipes.organization_id', 'org_equipes.organization_id'); }
}
