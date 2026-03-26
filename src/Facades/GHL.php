<?php

namespace Dwoodard\GHL\Facades;

use Dwoodard\GHL\GHLService;
use Illuminate\Support\Facades\Facade;

/**
 * Facade for the GHL service.
 *
 * @see GHLService
 *
 * @method static \Dwoodard\GHL\Resources\Contacts contacts() Get the Contacts resource instance
 */
class GHL extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'ghl';
    }
}
