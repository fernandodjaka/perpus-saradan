<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'classroom_id',
        'nisn',
        'class',
        'phone_number',
        'address',
        'max_borrow_limit',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function getClassAttribute($value)
    {
        return $this->classroom ? $this->classroom->full_name : ($value ?? 'Umum');
    }

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function activeBorrowsCount(): int
    {
        return $this->borrows()->whereIn('status', ['borrowed', 'late'])->count();
    }

    public function canBorrow(): bool
    {
        return true;
    }
}
