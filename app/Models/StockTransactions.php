<?php
use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    protected $fillable = [
        'fertilizer_id',
        'quantity',
        'type',
        'description',
        'performed_by',
    ];

    public function fertilizer()
    {
        return $this->belongsTo(Fertilizer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}