<?php declare(strict_types=1);

namespace Api\Models;


use Illuminate\Database\Eloquent\Model;


class UserORM extends Model
{

    protected $table = 'users';
    

    protected $fillable = [
        'name',
        'email',
        'type',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

}

