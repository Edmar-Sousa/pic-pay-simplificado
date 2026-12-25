<?php declare(strict_types=1);


namespace Api\Persistence\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;



/**
 * @property string $id
 * @property string $from_account
 * @property string $to_account
 * @property string $owner
 * @property int $value
 * 
 * @method static TransactionORM create(array{
 *  from_account: string,
 *  to_account: string,
 *  owner: string,
 *  value: int
 * } $attributes = [])
 */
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
