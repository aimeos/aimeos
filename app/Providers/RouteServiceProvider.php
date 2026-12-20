<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/profile';


    /**
     * Returns the relative URL to the home of the user
     *
     * @return string Relative URL
     */

    public static function home()
    {
        if( config( 'app.shop_registration' ) ) {
            return route('aimeos_shop_admin');
        }

        return airoute( 'aimeos_shop_account' );
    }


    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // OAuth discovery and client registration for MCP clients
            if (config('app.shop_mcp_auth') === 'passport') {
                Route::middleware('api')->group(fn () => \Laravel\Mcp\Facades\Mcp::oauthRoutes());
            }
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('auth', function (Request $request) {
            if ($request->isMethodSafe()) {
                return Limit::none();
            }

            $key = $request->route()?->uri() . '|';

            if ($id = $request->user()?->id) {
                return Limit::perMinute(6)->by($key . $id);
            }

            // IPv6 clients usually own a /64 network and often a /56 or /48 too
            if ($network = $this->network($request, 64)) {
                return [
                    Limit::perMinute(6)->by($key . $network),
                    Limit::perMinute(30)->by($key . $this->network($request, 48)),
                ];
            }

            return Limit::perMinute(6)->by($key . $request->ip());
        });
    }

    /**
     * Returns the IPv6 network of the client
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int $bits Prefix length, must be a multiple of 8
     * @return string|null IPv6 network or NULL for IPv4 clients
     */
    protected function network(Request $request, int $bits) : ?string
    {
        $bin = @inet_pton((string) $request->ip());

        // IPv4-mapped addresses (::ffff:1.2.3.4) are IPv4 clients
        if ($bin === false || strlen($bin) !== 16 || str_starts_with($bin, str_repeat("\0", 10) . "\xff\xff")) {
            return null;
        }

        return inet_ntop(str_pad(substr($bin, 0, $bits / 8), 16, "\0")) . '/' . $bits;
    }
}
