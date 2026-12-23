<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'invoice_code',
        'access_token',
        'course_password',
        'buyer_name',
        'buyer_email',
        'buyer_whatsapp',
        'product_id',
        'amount',
        'status',
        'payment_method',
        'payment_url',
        'paid_at',
        'access_expires_at',
    ];

    protected $casts = [
        'paid_at'           => 'datetime',
        'access_expires_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function activateCourseAccess(): void
    {
        if ($this->product && $this->product->type === 'course') {
            $days = $this->product->access_days ?? 30;
            $this->update([
                'course_password'   => $this->course_password ?? ('HAA-' . random_int(1000, 9999)),
                'access_expires_at' => $days > 0 ? now()->addDays($days) : null,
            ]);
        }
    }

    public function isCourseActive(): bool
    {
        if ($this->status !== 'paid') {
            return false;
        }
        if ($this->access_expires_at === null) {
            return true;
        }
        return now()->lte($this->access_expires_at);
    }
}
