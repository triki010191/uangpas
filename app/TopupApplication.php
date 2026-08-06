<?php

namespace App;

use App\Observers\LoanApplicationObserver;
use App\Traits\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use \DateTimeInterface;

class TopupApplication extends Model
{
    use SoftDeletes, Auditable;

    public $table = 'topup_applications';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'topup_amount',
        'description',
        // 'analyst_id',
        // 'cfo_id',
        'created_at',
        'updated_at',
        'deleted_at',
        'created_by_id',
        'rfc',
        'created'
        // 'status_id',
    ];

    protected $casts = [
        'topup_amount' => 'float',
    ];

    protected static function booted()
    {
        // self::observe(LoanApplicationObserver::class);
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    /*
    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }

    public function analyst()
    {
        return $this->belongsTo(User::class, 'analyst_id');
    }

    public function cfo()
    {
        return $this->belongsTo(User::class, 'cfo_id');
    }
    */

    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
    public function client()
    {
        return $this->belongsTo('App\Client', 'rfc');
    }
    public function user() {
        return $this->belongsTo(User::class, 'created_by_id');
    }
    /*
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
*/



    public function logs()
    {
        return $this->morphMany(AuditLog::class, 'subject');
    }
}
