<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Torpe extends Model
{
    protected $table = "torpek";

    // Table does not have Laravel timestamp columns
    public $timestamps = false;

    protected $fillable = ["name", "clan", "gender", "weight", "height"];

    /** Map Hungarian DB column names to English attribute names via accessors/mutators */
    /** @use HasFactory<\Database\Factories\TorpeFactory> */
    use HasFactory;

    // Accessors (read English attribute names backed by Hungarian columns)
    public function getNameAttribute()
    {
        return $this->attributes['nev'] ?? null;
    }

    public function getClanAttribute()
    {
        return $this->attributes['klan'] ?? null;
    }

    public function getGenderAttribute()
    {
        return $this->attributes['nem'] ?? null;
    }

    public function getWeightAttribute()
    {
        return $this->attributes['suly'] ?? null;
    }

    public function getHeightAttribute()
    {
        return $this->attributes['magassag'] ?? null;
    }

    // Mutators (allow setting English attributes and write to Hungarian columns)
    public function setNameAttribute($value)
    {
        $this->attributes['nev'] = $value;
    }

    public function setClanAttribute($value)
    {
        $this->attributes['klan'] = $value;
    }

    public function setGenderAttribute($value)
    {
        $this->attributes['nem'] = $value;
    }

    public function setWeightAttribute($value)
    {
        $this->attributes['suly'] = $value;
    }

    public function setHeightAttribute($value)
    {
        $this->attributes['magassag'] = $value;
    }
}
