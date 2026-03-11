<?php
// app/Models/Order.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{

    protected $fillable = [
        'order_number',
        'client_id',
        'order_date',
        'status',
        'total_amount',
        'notes'
    ];

    protected $casts = [
        'order_date' => 'date',
        'total_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'new' => '<span class="badge bg-info">Nowe</span>',
            'processing' => '<span class="badge bg-warning">W realizacji</span>',
            'completed' => '<span class="badge bg-success">Zakończone</span>',
            'cancelled' => '<span class="badge bg-danger">Anulowane</span>',
            default => '<span class="badge bg-secondary">Nieznany</span>',
        };
    }

    public function getFormattedTotalAttribute(): string
    {
        return number_format($this->total_amount, 2) . ' zł';
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(uniqid());
        });
    }
}
