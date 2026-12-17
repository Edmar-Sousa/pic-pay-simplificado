<?php declare(strict_types=1);

namespace Api\Models;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;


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



    /**
     * @return HasOne<DocumentORM, $this>
     */
    public function document(): HasOne
    {
        return $this->hasOne(DocumentORM::class, 'user_id');
    }
}

