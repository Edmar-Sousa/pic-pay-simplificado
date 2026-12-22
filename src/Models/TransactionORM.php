<?php declare(strict_types=1);


namespace Api\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;


class TransactionORM extends Model
{
    use HasUuids;

    protected $table = 'transactions';


    protected $fillable = [
        'from_account',
        'to_account',
        'owner',
        'value',
    ];

}
