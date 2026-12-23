<?php

namespace Webkul\BagistoApi\Support;

use Webkul\Admin\Http\Middleware\InspectSystemHealth;

class CoreCapabilities
{
    /**
     * Include the admin health inspection when the installed core provides it.
     */
    public function adminHealthMiddleware(): array
    {
        return class_exists(InspectSystemHealth::class) ? [InspectSystemHealth::class] : [];
    }
}
