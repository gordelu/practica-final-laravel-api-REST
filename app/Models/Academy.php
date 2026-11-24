<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Academy extends Model
{
    /** @use HasFactory<\Database\Factories\AcademyFactory> */
    use HasFactory;

    // user_id NO: el propietario lo pone el servidor (el dueño del token), nunca el JSON del cliente
    protected $fillable = ['name', 'description', 'address', 'phone', 'email'];

    // N:1 → propietario de la academia
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 1:N → cursos que imparte la academia
    public function courses()
    {
        return $this->hasMany(Course::class);   // busca courses.academy_id
    }
}
