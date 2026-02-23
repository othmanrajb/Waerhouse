<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categore extends Model
{
    use HasFactory;
    protected $table = 'categores';
    protected $fillable = [
        'name',
        'description',
    ];
    public function itmes()
    {
        return $this->hasMany(itme::class);
    }
}
