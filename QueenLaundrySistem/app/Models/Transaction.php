<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code',
        'admin_id',
        'customer_id',
        'weight',
        'quantity',
        'service_id',
        'total_price',
        'status',
        'payment_method',
        'payment_status',
        'payment_proof',
        'paid_at'
    ];

    protected $casts = [
        'paid_at' => 'datetime'
    ];

    // Relasi
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Relasi untuk multiple services dalam satu invoice
    public function invoiceDetails()
    {
        return $this->hasMany(Transaction::class, 'invoice_code', 'invoice_code');
    }

    // Generate invoice code otomatis
    public static function generateInvoiceCode()
    {
        $last = self::latest('id')->first();

        if (!$last) {
            return 'LND-0001';
        }

        $lastNumber = (int) substr($last->invoice_code, -4);
        $newNumber = $lastNumber + 1;

        return 'LND-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}