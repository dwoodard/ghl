# GHL - GoHighLevel Laravel Package

A comprehensive Laravel package for integrating with the GoHighLevel API.

## Installation

Add to your Laravel project's `composer.json`:

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "./packages/dwoodard/ghl"
    }
  ],
  "require": {
    "dwoodard/ghl": "*"
  }
}
```

Then run:

```bash
composer require dwoodard/ghl
```

## Configuration

Publish the config file:

```bash
php artisan vendor:publish --tag=ghl-config
```

Add to your `.env` file:

```env
GHL_ENABLED=true
GHL_API_TOKEN=your_ghl_api_token_here
GHL_API_URL=https://rest.gohighlevel.com
GHL_CACHE_CUSTOM_FIELDS=86400
```

## Usage

### Contacts

#### Get Custom Fields (Cached)
```php
use Dwoodard\GHL\Facades\GHL;

$fieldMap = GHL::contacts()->getCustomFields();
// Returns: ['firstName' => 'field_1', 'email' => 'field_2', ...]
```

#### Find Contact by Email
```php
$contact = GHL::contacts()->findByEmail('user@example.com');
// Returns: ['id' => '...', 'firstName' => '...', 'email' => '...'] or null
```

#### Find Contact by User Object
```php
$user = auth()->user();
$contact = GHL::contacts()->findByUser($user);
// Returns contact matching user's email or null
```

#### Get Contact by ID
```php
$contact = GHL::contacts()->getById('contact_id');
// Returns: full contact object
```

#### Create Contact
```php
$contact = GHL::contacts()->create([
    'firstName' => 'John',
    'lastName' => 'Doe',
    'email' => 'john@example.com',
    'phone' => '+1234567890',
    'source' => 'Website',
    'tags' => ['vip', 'prospect'],
    'customFields' => [
        'field_1' => 'value_1',
    ]
]);
// Returns: created contact object or null if GHL is disabled
```

#### Update Contact
```php
$contact = GHL::contacts()->update('contact_id', [
    'firstName' => 'Jane',
    'email' => 'jane@example.com',
    'tags' => ['active'],
]);
// Returns: updated contact object or null if GHL is disabled
```

#### Add Tags to Contact
```php
GHL::contacts()->addTags('contact_id', ['vip', 'prospect', 'hot-lead']);
// Does nothing if GHL is disabled
```

#### List Contacts
```php
$contacts = GHL::contacts()->list([
    'limit' => 10,
    'offset' => 0,
    'query' => 'search term',
]);
// Returns: array of contact objects
```

#### Delete Contact
```php
$deleted = GHL::contacts()->delete('contact_id');
// Returns: true if successful, false if GHL is disabled
```

## Features

- **Authentication**: Bearer token authentication with headers
- **Caching**: Automatic caching of custom fields (24 hours by default)
- **Validation**: Built-in request validation with Laravel Validator
- **Error Handling**: Custom exception handling for API errors
- **Disabled Mode**: All operations can be disabled via config
- **Resource-based**: Clean separation of concerns with resource classes

## Testing

Run tests with:

```bash
./vendor/bin/pest packages/dwoodard/ghl/tests
```

## API Reference

For detailed GoHighLevel API documentation, see:
https://old-public-api.gohighlevel.com/

## License

MIT
