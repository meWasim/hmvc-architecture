<?php

use App\Core\Modules\ModuleServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\ConsoleServiceProvider;

return [
    AppServiceProvider::class,
    ConsoleServiceProvider::class,
    ModuleServiceProvider::class,
];
