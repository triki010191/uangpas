<?php

namespace App;

use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use \DateTimeInterface;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use Auditable;
    use SoftDeletes;
    protected $primaryKey = 'rfc';
    public $incrementing = false;

    protected $fillable = [
        'rfc', 'name', 'email', 'phone', 'address', 'vaNo', 'qrcode_path', 'id'
    ];

    protected $casts = [
        'amount' => 'float',
        'before_amount' => 'float',
    ];

    // This model can generate 1 or N sales
    public function sales() {
        return $this->hasMany('App\Sale', 'rfc');
    }
    public function TopupApplication() {
        return $this->hasMany('App\TopupApplication', 'rfc');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }


}
