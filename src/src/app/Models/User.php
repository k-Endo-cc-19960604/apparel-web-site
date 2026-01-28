<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Product;


class User extends Authenticatable
{
    use HasFactory;

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    protected $fillable = ['name', 'email', 'password_hash'];

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function favorites()
    {
        return $this->belongsToMany(Product::class,'favorites')->withTimestamps();

    }
}

