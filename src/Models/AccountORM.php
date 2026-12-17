<?php declare(strict_types=1);

namespace Api\Models;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;


class AccountORM extends Model
{

    use HasUuids;


    protected $table = 'accounts';
    

    protected $fillable = [
        'user_id',
        'balance',
    ];


}

