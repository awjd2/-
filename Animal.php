<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'species',
        'created_by',
    ];

    /**
     * 动物拥有多个 PDF 档案
     */
    public function files()
    {
        return $this->hasMany(FileRecord::class, 'animal_id');
    }

    /**
     * 动物拥有多条护理记录
     */
    public function careLogs()
    {
        return $this->hasMany(CareLog::class, 'animal_id');
    }
}
