<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = 'tasks';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'priority',
        'status',
        'deadline',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer', // agar perbandingan kepemilikan (===) konsisten di semua driver DB
            'deadline' => 'date',
        ];
    }

    // Relasi ke User (M:1)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
