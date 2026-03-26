<?php

namespace Dwoodard\GHL;

use Dwoodard\GHL\Resources\Contacts;

/**
 * Main GHL Service for accessing API resources.
 *
 * @method \Dwoodard\GHL\Resources\Contacts contacts() Get the Contacts resource
 */
class GHLService
{
    /**
     * Get the Contacts resource instance.
     */
    public function contacts(): Contacts
    {
        return new Contacts;
    }
}
