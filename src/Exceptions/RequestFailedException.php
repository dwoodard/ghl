<?php

namespace Dwoodard\GHL\Exceptions;

use Exception;
use Illuminate\Http\Client\Response;

class RequestFailedException extends Exception
{
    public function __construct(Response $response)
    {
        $status = $response->status();
        $body = $response->body();

        parent::__construct(
            "GHL API request failed with status {$status}: {$body}",
            $status
        );
    }
}
