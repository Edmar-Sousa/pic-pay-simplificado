<?php declare(strict_types=1);

namespace Api\Models;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;


class UserORM extends Model
{

    use HasUuids;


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

