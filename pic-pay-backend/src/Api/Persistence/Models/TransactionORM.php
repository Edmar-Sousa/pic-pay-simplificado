<?php declare(strict_types=1);


namespace Api\Persistence\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;



/**
 * @property string $id
 * @property string $from_account
 * @property string $to_account
 * @property string $owner
 * @property int $value
 * @property Carbon $created_at
 * @property Carbon $updated_at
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


    /**
     * @return BelongsTo<$this, TransactionORM>
     */
    public function fromAccount() 
    {
        return $this->belongsTo(AccountORM::class, 'from_account', 'id');
    }


    /**
     * @return BelongsTo<$this, TransactionORM>
     */
    public function toAccount()
    {
        return $this->belongsTo(AccountORM::class, 'to_account', 'id');
    }
}
