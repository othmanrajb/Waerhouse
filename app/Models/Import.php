<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Import extends Model
{
    use HasFactory;
    protected $table = 'imports';
    protected $fillable = [
        'approved_by',
        'status',
        'note',
        'import_date',
    ];
    public function itmes()
    {
        return $this->belongsToMany(itme::class);
    }
    function user()
    {
        return $this->belongsTo(User::class);
    }   
}
