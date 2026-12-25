<?php declare(strict_types=1);

namespace Api\Persistence\Models;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;


/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property string $type
 * @property string $password
 * @property DocumentORM|null $document
 * 
 * @method static UserORM create(array{
 *  name: string,
 *  email: string,
 *  type: string,
 *  password: string
 * } $attributes = [])
 */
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

    /** protected $hidden = [
     *     'password',
     * ]; 
     */



    /**
     * @return HasOne<DocumentORM, $this>
     */
    public function document(): HasOne
    {
        return $this->hasOne(DocumentORM::class, 'user_id');
    }
}

