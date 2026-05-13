<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    // Relacionamento 1:1
    public function studentCard()
    {
        return $this->hasOne(StudentCard::class);
    }

    // Relacionamento N:N
    public function courses()
    {
        return $this->belongsToMany(Course::class)->withPivot('grade')->withTimestamps();
    }
}
