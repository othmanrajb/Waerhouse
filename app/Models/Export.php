<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Export extends Model
{
    use HasFactory;
    protected $table = 'exports';
    protected $fillable = [
        'approved_by',
        'recevied_by',
        'status',
        'note',
        'export_date',
    ];
    public function itmes()
    {
        return $this->hasMany(itme::class);
    }
    function user()
    {
        return $this->belongsTo(User::class);
    }
}
