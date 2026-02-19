<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    protected $fillable = [
        'user_id',
        'otp',
        'expires_at',
        'used',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used' => 'boolean',
    ];

    /**
     * Get the user that owns the OTP.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate a new OTP for the given user.
     */
    public static function generateFor(User $user)
    {
        // Invalidate any existing OTPs for this user
        self::where('user_id', $user->id)
            ->where('used', false)
            ->update(['used' => true]);

        // Generate a new 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Create and return the new OTP
        return self::create([
            'user_id' => $user->id,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(5), // 5 minutes validity
        ]);
    }

    /**
     * Check if the OTP is valid.
     */
    public function isValid()
    {
        return !$this->used && $this->expires_at->isFuture();
    }

    /**
     * Mark the OTP as used.
     */
    public function markAsUsed()
    {
        $this->used = true;
        $this->save();
    }
}
