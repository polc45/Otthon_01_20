<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tarna extends Model
{
    /** @use HasFactory<\Database\Factories\TarnaFactory> */
    use HasFactory;

    protected $table = "tarnak";

    // Table does not have Laravel timestamp columns
    public $timestamps = false;

    protected $fillable = ["name", "stoneId", "kozet_id"];

    // Map Hungarian DB column `nev` -> `name`, and expose `kozet_id` attribute
    public function getNameAttribute()
    {
        return $this->attributes['nev'] ?? null;
    }

    public function setNameAttribute($value)
    {
        $this->attributes['nev'] = $value;
    }

    public function getKozetIdAttribute()
    {
        return $this->attributes['kozet_id'] ?? null;
    }

    public function setKozetIdAttribute($value)
    {
        $this->attributes['kozet_id'] = $value;
    }
}
