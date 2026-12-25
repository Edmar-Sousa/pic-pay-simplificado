<?php declare(strict_types=1);

namespace Api\Persistence\Models;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;


/**
 * @property string $id
 * @property string $user_id
 * @property string $type
 * @property string $value
 * 
 * @method static DocumentORM create(array{
 *  user_id: string,
 *  type: string,
 *  value: string
 * } $attributes = [])
 * 
 */
class DocumentORM extends Model
{

    use HasUuids;


    protected $table = 'documents';
    

    protected $fillable = [
        'user_id',
        'type',
        'value',
    ];


}

