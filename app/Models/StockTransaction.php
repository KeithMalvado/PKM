<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'fertilizer_id',
        'user_id',
        'type',
        'quantity',
        'note',
        'reference_type',
        'reference_id',
    ];

    const TYPE_IN = 'in';
    const TYPE_OUT = 'out';

    public function fertilizer()
    {
        return $this->belongsTo(Fertilizer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isIncoming()
    {
        return $this->type === self::TYPE_IN;
    }

    public function isOutgoing()
    {
        return $this->type === self::TYPE_OUT;
    }
}