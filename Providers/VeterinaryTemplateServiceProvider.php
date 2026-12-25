<?php

namespace Templates\Veterinary\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class VeterinaryTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Veterinary';

    protected string $moduleNameLower = 'veterinary';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
