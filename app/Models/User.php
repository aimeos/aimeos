<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'siteid',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Revokes all Sanctum and Passport API tokens of the user
     */
    public function revokeTokens(): void
    {
        $this->tokens()->delete();

        if (class_exists(\Laravel\Passport\Passport::class) && config('app.shop_mcp_auth') === 'passport') {
            // OAuthUser::tokens() skips clients without provider, e.g. registered by MCP clients
            \Laravel\Passport\Passport::refreshToken()->whereHas('accessToken', fn ($query) => $query->where('user_id', $this->getKey()))->delete();
            \Laravel\Passport\Passport::token()->where('user_id', $this->getKey())->delete();
        }
    }

    /**
     * Returns the code of the site the user belongs to
     *
     * Used for links sent to the user instead of the request host, which can be forged.
     *
     * @return string Site code
     */
    public function siteCode(): string
    {
        return DB::table('mshop_locale_site')->where('siteid', (string) $this->siteid)->where('status', 1)->value('code')
            ?: config('shop.mshop.locale.site', 'default');
    }
}
