<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi melalui mass assignment (seperti updateOrCreate).
     * Kolom 'id' wajib dimasukkan karena Anda mengisi ID-nya secara manual.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'name',
        'address',
    ];

    /**
     * Nonaktifkan ini JIKA kolom 'id' Anda BUKAN auto-increment (bukan serial 1, 2, 3).
     * Misalnya jika ID Anda berasal dari sistem eksternal atau berupa string/UUID.
     * 
     * public $incrementing = false;
     */
}
