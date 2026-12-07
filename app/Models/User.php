<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])] // role & plan sengaja tidak di sini
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const PLANS = [
    'free' => 'Belum berlangganan',
    'pro' => 'Pro',
    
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
            'plan_expires_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getPlanLabelAttribute(): string
    {
        return self::PLANS[$this->plan] ?? ucfirst((string) $this->plan);
    }

    public function getIsPlanExpiredAttribute(): bool
    {
        return $this->plan_expires_at !== null && $this->plan_expires_at->isPast();
    }
    public function hasActivePlan(): bool
{
    return $this->isAdmin()
        || ($this->plan_expires_at !== null && $this->plan_expires_at->isFuture());
}

/** Aktifkan/perpanjang paket. Jika masih aktif, ditambah dari tanggal berakhir. */
public function activatePlan(int $months = 1): void
{
    $start = ($this->plan_expires_at && $this->plan_expires_at->isFuture())
        ? $this->plan_expires_at
        : now();

    $this->forceFill([
        'plan' => 'pro',
        'plan_expires_at' => $start->copy()->addMonthsNoOverflow($months),
    ])->save();
}

public function grantPlan(Request $request, User $user)
{
    $data = $request->validate([
        'months' => ['required', 'integer', 'min:1', 'max:36'],
    ]);

    $user->activatePlan((int) $data['months']);

    return back()->with(
        'success',
        "Paket Pro {$user->name} aktif sampai " . $user->plan_expires_at->translatedFormat('d F Y') . '.'
    );
}

public function revokePlan(User $user)
{
    $user->forceFill([
        'plan'            => 'free',
        'plan_expires_at' => null,
    ])->save();

    return back()->with('success', "Paket Pro {$user->name} dicabut, kembali ke Free.");
}
    public function categories(): HasMany    { return $this->hasMany(Category::class); }
    public function transactions(): HasMany  { return $this->hasMany(Transaction::class); }
    public function budgets(): HasMany       { return $this->hasMany(Budget::class); }
    public function goals(): HasMany         { return $this->hasMany(Goal::class); }
    public function wallets(): HasMany       { return $this->hasMany(Wallet::class); }
    public function transfers(): HasMany     { return $this->hasMany(Transfer::class); }
    public function subscriptions(): HasMany { return $this->hasMany(Subscription::class); }
    public function payments(): HasMany      { return $this->hasMany(Payment::class); }
}