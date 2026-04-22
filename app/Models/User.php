<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    public $timestamps = false;

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class, 'user_id');
    }
    public function stockOpnames()
{
    return $this->hasMany(StockOpname::class, 'user_id');
}
public function activities()
{
    return $this->hasMany(UserActivity::class, 'user_id');
}
}