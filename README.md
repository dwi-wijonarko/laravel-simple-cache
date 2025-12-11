# Laravel Simple Cache Manager

[![Latest Version on Packagist](https://img.shields.io/packagist/v/dwi-wijonarko/laravel-simple-cache.svg?style=flat-square)](https://packagist.org/packages/dwi-wijonarko/laravel-simple-cache)
[![Total Downloads](https://img.shields.io/packagist/dt/dwi-wijonarko/laravel-simple-cache.svg?style=flat-square)](https://packagist.org/packages/dwi-wijonarko/laravel-simple-cache)

A simple and elegant cache management package for Laravel with tag support, cache warming, pattern-based clearing, and a beautiful monitoring dashboard.

## Features

- 🏷️ **Tag-based caching** - Organize and clear cache by tags
- 🔥 **Cache warming** - Pre-load cache with predefined data
- 🎯 **Pattern clearing** - Clear multiple cache keys using Redis patterns
- 📊 **Dashboard** - Beautiful web interface to monitor and manage cache
- 🛠️ **Artisan commands** - CLI tools for cache management
- 🔌 **Trait support** - Easy integration with Eloquent models
- 📝 **Helper functions** - Convenient global helpers
- 🚀 **Fluent API** - Chainable methods for clean code

## Requirements

- PHP 8.0 or higher
- Laravel 9.x, 10.x, or 11.x
- Redis (optional, for advanced features)

## Installation

Install the package via Composer:

```bash
composer require dwi-wijonarko/laravel-simple-cache
```

Publish the configuration file:

```bash
php artisan vendor:publish --tag=simple-cache-config
```

Optionally, publish the views:

```bash
php artisan vendor:publish --tag=simple-cache-views
```

## Configuration

The configuration file `config/simple-cache.php` contains:

```php
return [
    'default_ttl' => 3600, // Default cache TTL in seconds
    'auto_clear_on_save' => true, // Auto clear cache on model save
    'auto_clear_on_delete' => true, // Auto clear cache on model delete
    'dashboard_enabled' => true, // Enable/disable dashboard
    'dashboard_route' => 'cache-dashboard', // Dashboard route
    'dashboard_middleware' => ['web', 'auth'], // Dashboard middleware
    'warmers' => [], // Cache warmers configuration
];
```

## Usage

### Basic Usage

```php
use DwiWijonarko\SimpleCache\Facades\CacheManager;

// Store cache
CacheManager::put('key', 'value', 3600);

// Retrieve cache
$value = CacheManager::get('key');

// Remember cache
$users = CacheManager::remember('users', function () {
    return User::all();
}, 3600);

// Forget cache
CacheManager::forget('key');
```

### Tagged Cache

```php
// Store with tags
CacheManager::tags(['users', 'active'])
    ->put('active_users', $users, 3600);

// Retrieve with tags
$users = CacheManager::tags(['users', 'active'])
    ->get('active_users');

// Clear by tags
CacheManager::tags(['users'])->flush();
```

### Cache Warming

Define warmers in `config/simple-cache.php`:

```php
'warmers' => [
    'homepage:stats' => [
        'callback' => fn() => [
            'users' => User::count(),
            'posts' => Post::count(),
        ],
        'tags' => ['homepage', 'stats'],
        'ttl' => 3600,
    ],
],
```

Warm cache via command:

```bash
php artisan cache:warm
php artisan cache:warm --force
```

### Pattern-based Clearing (Redis only)

```php
// Clear all user cache keys
CacheManager::clearByPattern('users:*');
```

### Model Integration

Use the `Cacheable` trait in your models:

```php
use DwiWijonarko\SimpleCache\Traits\Cacheable;

class User extends Model
{
    use Cacheable;
    
    protected $cachePrefix = 'user';
    protected $cacheTags = ['users'];
    protected $cacheTtl = 3600;
}

// Usage
$users = User::cached();
$user->cacheModel();
$user->clearCache();
```

### Helper Functions

```php
// Get cache manager instance
$cache = simple_cache();

// Tagged cache helper
cache_tags(['users', 'active'])->put('key', 'value');
```

## Artisan Commands

```bash
# Display cache statistics
php artisan cache:stats

# Clear cache by tag
php artisan cache:clear-tag users posts

# Warm cache
php artisan cache:warm
php artisan cache:warm --force
```

## Dashboard

Access the cache dashboard at: `http://your-app.test/cache-dashboard`

The dashboard provides:
- Real-time cache statistics
- Clear cache by tag
- Clear cache by pattern (Redis)
- Warm cache button

Configure dashboard access in `config/simple-cache.php`:

```php
'dashboard_enabled' => true,
'dashboard_route' => 'cache-dashboard',
'dashboard_middleware' => ['web', 'auth'],
```

## API Reference

### CacheManager Methods

```php
// Chainable configuration
->tags(array|string $tags)
->ttl(int $seconds)
->store(string $store)

// Cache operations
->remember(string $key, Closure $callback, int $ttl = null)
->rememberForever(string $key, Closure $callback)
->put(string $key, $value, int $ttl = null)
->get(string $key, $default = null)
->has(string $key)
->forget(string $key)
->flush()

// Advanced operations
->clearByPattern(string $pattern)
->warm(array $warmers)
->stats()
```

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## Security

If you discover any security-related issues, please email dwi.wijonarko@gmail.com instead of using the issue tracker.

## Credits

- [Dwi Wijonarko](https://github.com/dwi-wijonarko)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

## Support

For support, please open an issue on [GitHub](https://github.com/dwi-wijonarko/laravel-simple-cache/issues).
