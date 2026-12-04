<?php

declare(strict_types=1);

namespace Afree\Organisation\Infrastructure\Models;

use Illuminate\Database\Eloquent\Model;

final class Site extends Model
{
    protected $table = 'org_sites';
    protected $guarded = ['id'];
    public const CREATED_AT = 'cree_le';
    public const UPDATED_AT = 'modifie_le';
    protected function casts(): array { return ['actif' => 'boolean']; }
}
