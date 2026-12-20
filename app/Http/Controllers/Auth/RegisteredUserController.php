<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $this->check($request);

        $user = $this->user($request);

        event(new Registered($user));

        Auth::login($user);

        $params = $this->multivendor() && $request->code ? ['site' => $request->code] : [];
        return redirect(airoute( 'aimeos_home', $params ));
    }


    /**
     * Assigns the configured admin group to the user
     *
     * @param  \App\Models\User $user
     * @param  string $code Site code of the user
     */
    protected function group(User $user, string $code)
    {
        $context = app( 'aimeos.context' )->get();
        $context->setLocale( \Aimeos\MShop::create( $context, 'locale' )->bootstrap( $code ) );

        $manager = \Aimeos\MShop::create( $context, 'customer' );

        $group = \Aimeos\MShop::create( $context, 'group' )->find( config( 'app.shop_permission', 'admin' ) );
        $customer = $manager->get( $user->id, ['group'] )->setGroups( [$group->getId()] );

        $manager->save( $customer );
    }


    /**
     * Returns if vendors can register their own sites
     *
     * @return bool TRUE if vendor registration is enabled
     */
    protected function multivendor() : bool
    {
        return config( 'app.shop_multishop' ) && config( 'app.shop_registration' );
    }


    /**
     * Returns the site the registration request is sent to
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Aimeos\MShop\Locale\Item\Site\Iface Site item
     */
    protected function root(Request $request) : \Aimeos\MShop\Locale\Item\Site\Iface
    {
        $context = app( 'aimeos.context' )->get();
        $site = $request->route( 'site', $request->input( 'site', config( 'shop.mshop.locale.site', 'default' ) ) );

        return \Aimeos\MShop::create( $context, 'locale/site' )->find( $site );
    }


    /**
     * Returns the newly created user
     *
     * @param  \Illuminate\Http\Request $request
     * @return \App\Models\User $user
     */
    protected function user(Request $request) : \App\Models\User
    {
        $attr = [
            'name' => strip_tags( $request->code ?? $request->name ),
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        if( !$this->multivendor() ) {
            return User::create( $attr + ['siteid' => $this->root( $request )->getSiteId()] );
        }

        $code = $request->code;
        $context = app( 'aimeos.context' )->get();
        $manager = \Aimeos\MShop::create( $context, 'locale/site' );

        $item = $manager->create()->setCode( $code )->setLabel( $code )->setStatus( 1 );
        $site = $manager->insert( $item, $this->root( $request )->getId() );

        try
        {
            \Aimeos\Setup::use( new \Aimeos\Bootstrap() )->context( $context )->verbose( '' )->up( $code );

            $user = User::create( $attr + ['siteid' => $site->getSiteId()] );
            $this->group( $user, $code );
        }
        catch( \Throwable $t )
        {
            // also removes all data of the site including the user
            $manager->delete( $site->getId() );
            throw $t;
        }

        return $user;
    }


    /**
     * Validates the values entered for the user
     *
     * @param  \Illuminate\Http\Request $request
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function check(Request $request)
    {
        $rules = [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];

        if( $this->multivendor() ) {
            $rules['code'] = ['required', 'string', 'max:255', 'unique:mshop_locale_site', 'regex:/^[a-z0-9\-]+(\.[a-z0-9\-]+)?$/i'];
        } else {
            $rules['name'] = ['required', 'string', 'max:255'];
        }

        $request->validate($rules);

        if( $this->multivendor() ) {
            $this->throttle($request);
        }
    }


    /**
     * Limits the number of sites created per IP address
     *
     * @param  \Illuminate\Http\Request $request
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function throttle(Request $request)
    {
        $key = 'register|' . $request->ip();

        if( RateLimiter::tooManyAttempts( $key, 3 ) )
        {
            $seconds = RateLimiter::availableIn( $key );

            throw ValidationException::withMessages( [
                'code' => trans( 'auth.throttle', ['seconds' => $seconds, 'minutes' => ceil( $seconds / 60 )] ),
            ] );
        }

        RateLimiter::hit( $key, 600 );
    }
}
