<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $connection = 'mysql_main';

    protected $table = 'clients';

    protected $fillable = [
        'name',
        'type',
        'api_key',
        'credits',
    ];
}