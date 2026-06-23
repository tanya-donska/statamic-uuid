<?php

namespace DnskWork\Uuid;

use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    protected $fieldtypes = [
        Fieldtypes\Uuid::class,
    ];
}
