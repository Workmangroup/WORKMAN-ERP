<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_user')
            ->withPivot(['can_see_prices', 'can_see_margin', 'can_see_payroll', 'can_see_bank', 'can_export', 'can_approve'])
            ->withTimestamps();
    }

    /** Droits par société. Tout autre nom est refusé (refus par défaut). */
    public const COMPANY_RIGHTS = [
        'can_see_prices', 'can_see_margin', 'can_see_payroll', 'can_see_bank', 'can_export', 'can_approve',
    ];

    public function hasCompanyRight(Company $company, string $right): bool
    {
        if (! in_array($right, self::COMPANY_RIGHTS, true)) {
            return false;
        }

        return $this->companies()
            ->whereKey($company->id)
            ->wherePivot($right, true)
            ->exists();
    }
}
