<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'phone',
        'wallet_balance',
        'referral_code',
        'referred_by',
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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'wallet_balance' => 'decimal:2',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            if (!$user->referral_code) {
                $user->referral_code = 'AEEN-' . strtoupper(\Illuminate\Support\Str::random(6));
            }
        });

        static::created(function ($user) {
            // Sync with TomatoPHP accounts table to satisfy foreign keys
            \DB::table('accounts')->updateOrInsert(
                ['id' => $user->id],
                [
                    'name' => $user->name,
                    'username' => $user->email,
                    'email' => $user->email,
                    'password' => $user->password,
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        });
        
        static::updated(function ($user) {
            // Only sync to accounts when name, email, or password actually changed.
            // Avoid syncing on every update (e.g. remember_token, wallet_balance)
            // because AuthenticateSession hashes the password at login and any
            // unnecessary write can cause a session-expired loop.
            $dirty = $user->getDirty();
            $syncFields = array_intersect_key($dirty, array_flip(['name', 'email', 'password']));

            if (empty($syncFields)) {
                return;
            }

            $update = ['updated_at' => now()];
            if (isset($syncFields['name']))     $update['name']     = $user->name;
            if (isset($syncFields['email']))    { $update['username'] = $user->email; $update['email'] = $user->email; }
            if (isset($syncFields['password'])) $update['password'] = $user->password;

            \DB::table('accounts')->where('id', $user->id)->update($update);
        });

        static::deleted(function ($user) {
            \DB::table('accounts')->where('id', $user->id)->delete();
        });

        static::restored(function ($user) {
            \DB::table('accounts')->updateOrInsert(
                ['id' => $user->id],
                [
                    'name' => $user->name,
                    'username' => $user->email,
                    'email' => $user->email,
                    'password' => $user->password,
                    'is_active' => 1,
                    'updated_at' => now(),
                ]
            );
        });
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class, 'account_id');
    }

    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function deposit(float $amount, string $description = 'Deposit', string $type = 'deposit')
    {
        $this->increment('wallet_balance', $amount);
        $this->walletTransactions()->create([
            'amount' => $amount,
            'type' => $type,
            'description' => $description,
        ]);
    }

    public function withdraw(float $amount, string $description = 'Withdrawal')
    {
        if ($this->wallet_balance < $amount) {
            throw new \Exception('Insufficient wallet balance.');
        }
        $this->decrement('wallet_balance', $amount);
        $this->walletTransactions()->create([
            'amount' => -$amount,
            'type' => 'withdrawal',
            'description' => $description,
        ]);
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
}
