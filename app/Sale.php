<?php

namespace App;

// use App\Observers\SaleObserver;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use \DateTimeInterface;

class Sale extends Model
{
    use Auditable, SoftDeletes;
    protected $table = 'sales';

    protected $primaryKey = 'sale_id';

    public $incrementing = true;

    protected $fillable = [
        'total', 'rfc', 'id', 'created', 'status', 'created_by_id'
    ];

    protected $casts = [
        'total' => 'float',
    ];

    protected static function booted()
    {
        // self::observe(SaleObserver::class);
    }


    public function client() {
        return $this->belongsTo('App\Client', 'rfc')->withTrashed();
    }
    public function user() {
        return $this->belongsTo('App\User', 'id');
    }

    // This model can exists in N carts
    public function carts() {
        return $this->belongsToMany('App\Cart', 'sales', 'sale_id',
                                    'sale_id', 'sale_id', 'sale_id')
            ;
    }
    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }


}
