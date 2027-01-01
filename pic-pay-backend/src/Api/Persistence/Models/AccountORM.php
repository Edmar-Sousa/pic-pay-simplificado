<?php declare(strict_types=1);

namespace Api\Persistence\Models;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;



/**
 * @property string $id
 * @property string $user_id
 * @property int $balance
 * 
 * @method static AccountORM create(array{
 *  user_id: string,
 *  balance: int
 * } $attributes = [])
 */
class AccountORM extends Model
{

    use HasUuids;


    protected $table = 'accounts';
    

    protected $fillable = [
        'user_id',
        'balance',
    ];


    /**
     * @return BelongsTo<$this, AccountORM>
     */
    public function user()
    {
        return $this->belongsTo(UserORM::class, 'user_id', 'id');
    }

}

