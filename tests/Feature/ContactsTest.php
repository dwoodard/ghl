<?php

use Dwoodard\GHL\Facades\GHL;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

uses(TestCase::class)->beforeEach(function () {
    // Reset config for each test
    config(['ghl.enabled' => true]);
    config(['ghl.api_token' => 'test-token']);
    config(['ghl.api_url' => 'https://rest.gohighlevel.com']);
    config(['ghl.api_version' => 'v1']);
    config(['ghl.cache.custom_fields' => 86400]);

    // Clear cache
    Cache::flush();
})->in(__DIR__);

describe('Contacts Resource', function () {
    describe('getCustomFields', function () {
        it('fetches custom fields and returns mapped fieldKey => id', function () {
            Http::fake([
                '*custom-fields*' => Http::response([
                    'customFields' => [
                        ['fieldKey' => 'firstName', 'id' => 'field_1'],
                        ['fieldKey' => 'lastName', 'id' => 'field_2'],
                        ['fieldKey' => 'phone', 'id' => 'field_3'],
                    ],
                ], 200),
            ]);

            $result = GHL::contacts()->getCustomFields();

            expect($result)->toBe([
                'firstName' => 'field_1',
                'lastName' => 'field_2',
                'phone' => 'field_3',
            ]);
        });

        it('caches custom fields', function () {
            Http::fake([
                '*custom-fields*' => Http::response([
                    'customFields' => [
                        ['fieldKey' => 'email', 'id' => 'field_1'],
                    ],
                ], 200),
            ]);

            GHL::contacts()->getCustomFields();
            Http::fake();
            $result = GHL::contacts()->getCustomFields();

            expect($result)->toBe(['email' => 'field_1']);
        });
    });

    describe('findByEmail', function () {
        it('finds a contact by exact email', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts*' => Http::response([
                    'contacts' => [
                        ['id' => '1', 'email' => 'john@example.com', 'firstName' => 'John'],
                        ['id' => '2', 'email' => 'jane@example.com', 'firstName' => 'Jane'],
                    ],
                ], 200),
            ]);

            $contact = GHL::contacts()->findByEmail('john@example.com');

            expect($contact)->toBe([
                'id' => '1',
                'email' => 'john@example.com',
                'firstName' => 'John',
            ]);
        });

        it('returns null when contact not found', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts*' => Http::response([
                    'contacts' => [],
                ], 200),
            ]);

            $contact = GHL::contacts()->findByEmail('notfound@example.com');

            expect($contact)->toBeNull();
        });

        it('validates email format', function () {
            expect(fn () => GHL::contacts()->findByEmail('invalid-email'))
                ->toThrow(ValidationException::class);
        });
    });

    describe('findByUser', function () {
        it('finds a contact by user email', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts*' => Http::response([
                    'contacts' => [
                        ['id' => '1', 'email' => 'user@example.com', 'firstName' => 'User'],
                    ],
                ], 200),
            ]);

            $user = (object) ['email' => 'user@example.com'];
            $contact = GHL::contacts()->findByUser($user);

            expect($contact)->toBe([
                'id' => '1',
                'email' => 'user@example.com',
                'firstName' => 'User',
            ]);
        });

        it('throws exception if user has no email property', function () {
            expect(fn () => GHL::contacts()->findByUser((object) ['name' => 'John']))
                ->toThrow(\InvalidArgumentException::class);
        });
    });

    describe('create', function () {
        it('creates a new contact', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts' => Http::response([
                    'contact' => [
                        'id' => 'new_1',
                        'firstName' => 'John',
                        'email' => 'john@example.com',
                    ],
                ], 201),
            ]);

            $result = GHL::contacts()->create([
                'firstName' => 'John',
                'email' => 'john@example.com',
            ]);

            expect($result)->toHaveKey('id', 'new_1');
            expect($result)->toHaveKey('firstName', 'John');
        });

        it('returns null when GHL is disabled', function () {
            config(['ghl.enabled' => false]);

            $result = GHL::contacts()->create(['firstName' => 'John']);

            expect($result)->toBeNull();
        });

        it('validates input data', function () {
            expect(fn () => GHL::contacts()->create(['email' => 'invalid-email']))
                ->toThrow(ValidationException::class);
        });
    });

    describe('update', function () {
        it('updates an existing contact', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts/contact_1' => Http::response([
                    'contact' => [
                        'id' => 'contact_1',
                        'firstName' => 'Jane',
                        'email' => 'jane@example.com',
                    ],
                ], 200),
            ]);

            $result = GHL::contacts()->update('contact_1', [
                'firstName' => 'Jane',
                'email' => 'jane@example.com',
            ]);

            expect($result)->toHaveKey('id', 'contact_1');
            expect($result)->toHaveKey('firstName', 'Jane');
        });

        it('returns null when GHL is disabled', function () {
            config(['ghl.enabled' => false]);

            $result = GHL::contacts()->update('contact_1', ['firstName' => 'Jane']);

            expect($result)->toBeNull();
        });
    });

    describe('addTags', function () {
        it('adds tags to a contact', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts/contact_1' => Http::response([], 200),
            ]);

            GHL::contacts()->addTags('contact_1', ['vip', 'prospect']);

            Http::assertSent(function ($request) {
                return $request->url() === 'https://rest.gohighlevel.com/v1/contacts/contact_1' &&
                    $request->method() === 'PUT';
            });
        });

        it('does nothing when GHL is disabled', function () {
            config(['ghl.enabled' => false]);

            GHL::contacts()->addTags('contact_1', ['tag']);

            Http::assertNotSent(function () {
                return true;
            });
        });

        it('validates tags input', function () {
            expect(fn () => GHL::contacts()->addTags('contact_1', 'not-an-array'))
                ->toThrow(ValidationException::class);
        });
    });

    describe('getById', function () {
        it('retrieves a contact by ID', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts/contact_1' => Http::response([
                    'contact' => [
                        'id' => 'contact_1',
                        'firstName' => 'John',
                        'email' => 'john@example.com',
                    ],
                ], 200),
            ]);

            $contact = GHL::contacts()->getById('contact_1');

            expect($contact)->toHaveKey('id', 'contact_1');
        });

        it('validates contact ID', function () {
            expect(fn () => GHL::contacts()->getById(''))
                ->toThrow(ValidationException::class);
        });
    });

    describe('list', function () {
        it('lists all contacts', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts*' => Http::response([
                    'contacts' => [
                        ['id' => '1', 'firstName' => 'John'],
                        ['id' => '2', 'firstName' => 'Jane'],
                    ],
                ], 200),
            ]);

            $contacts = GHL::contacts()->list();

            expect($contacts)->toBeArray();
            expect($contacts)->toHaveCount(2);
        });

        it('filters contacts by query', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts*' => Http::response([
                    'contacts' => [
                        ['id' => '1', 'firstName' => 'John'],
                    ],
                ], 200),
            ]);

            GHL::contacts()->list(['query' => 'John']);

            Http::assertSent(function ($request) {
                return str_contains($request->url(), 'query=John');
            });
        });

        it('validates filter parameters', function () {
            expect(fn () => GHL::contacts()->list(['limit' => -1]))
                ->toThrow(ValidationException::class);
        });
    });

    describe('delete', function () {
        it('deletes a contact', function () {
            Http::fake([
                'https://rest.gohighlevel.com/v1/contacts/contact_1' => Http::response([], 204),
            ]);

            $result = GHL::contacts()->delete('contact_1');

            expect($result)->toBeTrue();
        });

        it('returns false when GHL is disabled', function () {
            config(['ghl.enabled' => false]);

            $result = GHL::contacts()->delete('contact_1');

            expect($result)->toBeFalse();
        });
    });
});
