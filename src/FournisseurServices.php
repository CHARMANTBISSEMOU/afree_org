<?php

declare(strict_types=1);

namespace Afree\Organisation;

use Afree\Base\Modules\ModuleServiceProvider;

final class FournisseurServices extends ModuleServiceProvider
{
    protected function moduleId(): string
    {
        return 'afree_org';
    }
}