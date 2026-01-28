<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;


class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'category',
        'price',
        'stock_quantity',
        'image_path'
    ];

    public function favoredUsers()
    {
        return $this->belongsToMany(User::class,'favorites')->withTimestamps();
    }
}
