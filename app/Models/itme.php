<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class itme extends Model
{
    use HasFactory;
    protected $table = 'itmes';
    protected $fillable = [
        'name',
        'categore_id',
    ];

    public function categore()
    {
        return $this->belongsTo(Categore::class);
    }
    public function imports()
    {
        return $this->belongsToMany(Import::class);
    }
    public function exports()
    {
        return $this->belongsToMany(Export::class);
    }
    function ware_house()
    {
        return $this->belongsTo(WareHouse::class);
    }
}
