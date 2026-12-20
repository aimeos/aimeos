<?php

use Illuminate\Support\Facades\Facade;

return [

    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    |
    | This value is the name of your application. This value is used when the
    | framework needs to place the application's name in a notification or
    | any other location as required by the application or its packages.
    |
    */

    'name' => env('APP_NAME', 'Aimeos'),

    /*
    |--------------------------------------------------------------------------
    | Enable multi-locale site
    |--------------------------------------------------------------------------
    |
    | Activates support for multiple locales (languages).
    | You have to add translations for some frontend strings in
    | ./resources/lang/<locale>/
    |
    */

    'shop_multilocale' => env('SHOP_MULTILOCALE', false),

    /*
    |--------------------------------------------------------------------------
    | Enable multi-tenancy features
    |--------------------------------------------------------------------------
    |
    | Activates routing for multiple shops (SaaS or marketplace). By default,
    | the account name is used in the URL but custom domains or subdomains
    | are also possible by using a different route configuration in the
    | ./config/shop.php file:
    | https://aimeos.org/docs/latest/laravel/customize/#adapt-the-routing
    |
    */

    'shop_multishop' => env('SHOP_MULTISHOP', false),

    /*
    |--------------------------------------------------------------------------
    | Enable multi-route URLs
    |--------------------------------------------------------------------------
    |
    | Resolves categories, products and CMS pages by their URL path without
    | a fixed route prefix like "/shop".
    |
    */

    'shop_multiroute' => env('SHOP_MULTIROUTE', false),

    /*
    |--------------------------------------------------------------------------
    | Enable merchant registration
    |--------------------------------------------------------------------------
    |
    | Activates self-registration for new sellers. They can register themselves
    | to get a new account and shop. They only need to confirm their e-mail and
    | can create and sell products immediately.
    |
    */

    'shop_registration' => env('SHOP_REGISTRATION', false),

    /*
    |--------------------------------------------------------------------------
    | Permission level for new merchants
    |--------------------------------------------------------------------------
    |
    | Possible values: "admin" and "editor"
    | Administrators can change everything in their own shop including payments
    | and delivery while editors can only manage content like products, etc.
    | The available panels for both can be configured:
    | https://aimeos.org/docs/latest/admin/jqadm/implement-panels/#permissions
    |
    */

    'shop_permission' => env('SHOP_PERMISSION', 'admin'),

    /*
    |--------------------------------------------------------------------------
    | Authentication for the MCP server
    |--------------------------------------------------------------------------
    |
    | Possible values: "sanctum" and "passport"
    | Sanctum uses API tokens created for each user while Passport (requires
    | "composer require laravel/passport") offers an OAuth login so remote AI
    | clients like Claude.ai or ChatGPT can connect without copying tokens.
    |
    */

    'shop_mcp_auth' => env('SHOP_MCP_AUTH', 'sanctum'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    |
    | This value determines the "environment" your application is currently
    | running in. This may determine how you prefer to configure various
    | services the application utilizes. Set this in your ".env" file.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    |
    | When your application is in debug mode, detailed error messages with
    | stack traces will be shown on every error that occurs within your
    | application. If disabled, a simple generic error page is shown.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    |
    | This URL is used by the console to properly generate URLs when using
    | the Artisan command line tool. You should set this to the root of
    | your application so that it is used when running Artisan tasks.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    'asset_url' => env('ASSET_URL'),

    /*
    |--------------------------------------------------------------------------
    | Trusted proxies and hosts
    |--------------------------------------------------------------------------
    |
    | Comma separated list of IP addresses or CIDR ranges of the load balancers
    | or reverse proxies in front of the application. Only these are allowed to
    | set X-Forwarded-* headers. Use "*" only if the application isn't directly
    | reachable from the internet. If the proxies aren't listed, all requests
    | seem to come from the proxy IP and share the same rate limits, so one
    | client can block e.g. the login for everyone.
    |
    | Additional host names (besides the one from APP_URL and its subdomains)
    | the application is reachable by, e.g. custom domains of shops.
    |
    */

    'trusted_proxies' => env('TRUSTED_PROXIES', '10.0.0.0/8,172.16.0.0/12,192.168.0.0/16,127.0.0.1,::1'),

    'trusted_hosts' => env('TRUSTED_HOSTS', ''),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default timezone for your application, which
    | will be used by the PHP date and date-time functions. We have gone
    | ahead and set this to a sensible default for you out of the box.
    |
    */

    'timezone' => 'UTC',

    /*
    |--------------------------------------------------------------------------
    | Application Locale Configuration
    |--------------------------------------------------------------------------
    |
    | The application locale determines the default locale that will be used
    | by the translation service provider. You are free to set this value
    | to any of the locales which will be supported by the application.
    |
    */

    'locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Application Fallback Locale
    |--------------------------------------------------------------------------
    |
    | The fallback locale determines the locale to use when the current one
    | is not available. You may change the value to correspond to any of
    | the language folders that are provided through your application.
    |
    */

    'fallback_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Faker Locale
    |--------------------------------------------------------------------------
    |
    | This locale will be used by the Faker PHP library when generating fake
    | data for your database seeds. For example, this will be used to get
    | localized telephone numbers, street address information and more.
    |
    */

    'faker_locale' => 'en_US',

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    |
    | This key is used by the Illuminate encrypter service and should be set
    | to a random, 32 character string, otherwise these encrypted strings
    | will not be safe. Please do this before deploying an application!
    |
    */

    'key' => env('APP_KEY'),

    'cipher' => 'AES-256-CBC',

    /*
    |--------------------------------------------------------------------------
    | Autoloaded Service Providers
    |--------------------------------------------------------------------------
    |
    | The service providers listed here will be automatically loaded on the
    | request to your application. Feel free to add your own services to
    | this array to grant expanded functionality to your applications.
    |
    */

    'providers' => [

        /*
         * Laravel Framework Service Providers...
         */
        Illuminate\Auth\AuthServiceProvider::class,
        Illuminate\Broadcasting\BroadcastServiceProvider::class,
        Illuminate\Bus\BusServiceProvider::class,
        Illuminate\Cache\CacheServiceProvider::class,
        Illuminate\Foundation\Providers\ConsoleSupportServiceProvider::class,
        Illuminate\Cookie\CookieServiceProvider::class,
        Illuminate\Database\DatabaseServiceProvider::class,
        Illuminate\Encryption\EncryptionServiceProvider::class,
        Illuminate\Filesystem\FilesystemServiceProvider::class,
        Illuminate\Foundation\Providers\FoundationServiceProvider::class,
        Illuminate\Hashing\HashServiceProvider::class,
        Illuminate\Mail\MailServiceProvider::class,
        Illuminate\Notifications\NotificationServiceProvider::class,
        Illuminate\Pagination\PaginationServiceProvider::class,
        Illuminate\Pipeline\PipelineServiceProvider::class,
        Illuminate\Queue\QueueServiceProvider::class,
        Illuminate\Redis\RedisServiceProvider::class,
        Illuminate\Auth\Passwords\PasswordResetServiceProvider::class,
        Illuminate\Session\SessionServiceProvider::class,
        Illuminate\Translation\TranslationServiceProvider::class,
        Illuminate\Validation\ValidationServiceProvider::class,
        Illuminate\View\ViewServiceProvider::class,

        /*
         * Package Service Providers...
         */

        /*
         * Application Service Providers...
         */
        App\Providers\AppServiceProvider::class,
        App\Providers\AuthServiceProvider::class,
        // App\Providers\BroadcastServiceProvider::class,
        App\Providers\EventServiceProvider::class,
        App\Providers\RouteServiceProvider::class,

    ],

    /*
    |--------------------------------------------------------------------------
    | Class Aliases
    |--------------------------------------------------------------------------
    |
    | This array of class aliases will be registered when this application
    | is started. However, feel free to register as many as you wish as
    | the aliases are "lazy" loaded so they don't hinder performance.
    |
    */

    'aliases' => Facade::defaultAliases()->merge([
        // 'ExampleClass' => App\Example\ExampleClass::class,
    ])->toArray(),

];
