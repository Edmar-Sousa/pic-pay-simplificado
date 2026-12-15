<?php declare(strict_types=1);

namespace Api\Models;


use Illuminate\Database\Eloquent\Model;


class User extends Model
{

    protected $table = 'users';
    

    protected $fillable = [
        'name',
        'email',
        'type',
    ];

    protected $hidden = [
        'password',
    ];

}

