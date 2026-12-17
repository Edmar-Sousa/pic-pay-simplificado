<?php declare(strict_types=1);

namespace Api\Models;


use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;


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

