<?php

namespace Dwoodard\GHL\Resources;

use Dwoodard\GHL\GHLRequest;
use Illuminate\Support\Facades\Cache;

/**
 * Contacts resource for GoHighLevel API.
 *
 * @see https://old-public-api.gohighlevel.com/#5fbc2b83-603d-4974-81c3-7d8658a79594
 */
class Contacts extends GHLRequest
{
    /**
     * Get all custom fields and return a map of fieldKey => id.
     *
     * @return array<string, string>
     */
    public function getCustomFields(): array
    {
        $cacheKey = 'ghl.custom_fields';
        $cacheDuration = config('ghl.cache.custom_fields', 86400);

        return Cache::remember($cacheKey, $cacheDuration, function () {
            $response = $this->client()->send('custom-fields', [], 'GET');

            $fields = $response['customFields'] ?? [];

            $customFieldMap = [];
            foreach ($fields as $field) {
                if (isset($field['fieldKey'], $field['id'])) {
                    $customFieldMap[$field['fieldKey']] = $field['id'];
                }
            }

            return $customFieldMap;
        });
    }

    /**
     * Find a contact by exact email address.
     */
    public function findByEmail(string $email): ?array
    {
        $this->validate(
            ['email' => $email],
            ['email' => 'required|email']
        );

        $response = $this->client()->send('contacts', ['query' => $email], 'GET');

        $contacts = $response['contacts'] ?? [];

        if (empty($contacts)) {
            return null;
        }

        // Find exact email match
        return collect($contacts)->firstWhere('email', $email);
    }

    /**
     * Find a contact by user email.
     *
     * @param  object  $user  Must have an 'email' property
     */
    public function findByUser(object $user): ?array
    {
        if (! isset($user->email)) {
            throw new \InvalidArgumentException('User object must have an email property');
        }

        return $this->findByEmail($user->email);
    }

    /**
     * Create a new contact.
     */
    public function create(array $data): ?array
    {
        if (! config('ghl.enabled')) {
            return null;
        }

        // Validate required fields
        $validated = $this->validate($data, [
            'firstName' => 'nullable|string',
            'lastName' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'source' => 'nullable|string',
            'tags' => 'nullable|array',
            'customFields' => 'nullable|array',
        ]);

        $response = $this->client()->send('contacts', $validated, 'POST');

        if (! is_array($response)) {
            return null;
        }

        return $response['contact'] ?? $response;
    }

    /**
     * Update an existing contact.
     */
    public function update(string $contactId, array $data): ?array
    {
        if (! config('ghl.enabled')) {
            return null;
        }

        $this->validate(
            ['contactId' => $contactId],
            ['contactId' => 'required|string']
        );

        $validated = $this->validate($data, [
            'firstName' => 'nullable|string',
            'lastName' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'source' => 'nullable|string',
            'tags' => 'nullable|array',
            'customFields' => 'nullable|array',
        ]);

        $response = $this->client()->send(
            "contacts/{$contactId}",
            $validated,
            'PUT'
        );

        if (! is_array($response)) {
            return null;
        }

        return $response['contact'] ?? $response;
    }

    /**
     * Add tags to a contact.
     *
     * @param  array|mixed  $tags
     */
    public function addTags(string $contactId, mixed $tags): void
    {
        if (! config('ghl.enabled')) {
            return;
        }

        $this->validate(
            ['contactId' => $contactId, 'tags' => $tags],
            [
                'contactId' => 'required|string',
                'tags' => 'required|array',
                'tags.*' => 'string',
            ]
        );

        $this->client()->send(
            "contacts/{$contactId}",
            ['tags' => $tags],
            'PUT'
        );
    }

    /**
     * Get a contact by ID.
     */
    public function getById(string $contactId): ?array
    {
        $this->validate(
            ['contactId' => $contactId],
            ['contactId' => 'required|string']
        );

        $response = $this->client()->send("contacts/{$contactId}", [], 'GET');

        if (! is_array($response)) {
            return null;
        }

        return $response['contact'] ?? $response;
    }

    /**
     * List all contacts with optional filtering.
     */
    public function list(array $filters = []): array
    {
        $validated = $this->validate($filters, [
            'limit' => 'nullable|integer|min:1|max:100',
            'offset' => 'nullable|integer|min:0',
            'query' => 'nullable|string',
            'email' => 'nullable|email',
        ]);

        $response = $this->client()->send('contacts', $validated, 'GET');

        if (is_array($response)) {
            return $response['contacts'] ?? $response;
        }

        return [];
    }

    /**
     * Delete a contact by ID.
     */
    public function delete(string $contactId): bool
    {
        if (! config('ghl.enabled')) {
            return false;
        }

        $this->validate(
            ['contactId' => $contactId],
            ['contactId' => 'required|string']
        );

        $this->client()->send("contacts/{$contactId}", [], 'DELETE');

        return true;
    }
}
