<?php

namespace Dwoodard\GHL;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class GHLRequest
{
    protected GHLClient $client;

    public function __construct()
    {
        $this->client = new GHLClient;
    }

    protected function client(): GHLClient
    {
        return $this->client;
    }

    /**
     * Validate data against rules.
     *
     *
     * @throws ValidationException
     */
    protected function validate(array $data, array $rules, array $messages = []): array
    {
        $validator = Validator::make($data, $rules, $messages);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return $validator->validated();
    }

    /**
     * Filter out null values from an array
     */
    protected function filterNull(array $data): array
    {
        return array_filter($data, fn ($value) => $value !== null);
    }
}
