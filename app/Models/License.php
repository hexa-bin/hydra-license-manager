<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class License extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'license_key',
        'product_id',
        'customer_id',
        'type',
        'status',
        'max_activations',
        'activations_count',
        'purchased_at',
        'expires_at',
        'purchase_code',
        'order_id',
        'notes',
    ];

    protected $casts = [
        'max_activations' => 'integer',
        'activations_count' => 'integer',
        'purchased_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($license) {
            if (empty($license->license_key)) {
                $license->license_key = self::generateLicenseKey();
            }
            if (empty($license->purchased_at)) {
                $license->purchased_at = now();
            }
        });
    }

    public static function generateLicenseKey(): string
    {
        $segments = [];
        for ($i = 0; $i < 4; $i++) {
            $segments[] = strtoupper(Str::random(8));
        }
        return implode('-', $segments);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function activations()
    {
        return $this->hasMany(Activation::class);
    }

    public function activeActivations()
    {
        return $this->activations()->where('is_active', true);
    }

    public function isValid(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->customer && $this->customer->is_blocked) {
            return false;
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    public function canActivate(): bool
    {
        if (!$this->isValid()) {
            return false;
        }

        return $this->activations_count < $this->max_activations;
    }

    public function remainingActivations(): int
    {
        return max(0, $this->max_activations - $this->activations_count);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }
}
