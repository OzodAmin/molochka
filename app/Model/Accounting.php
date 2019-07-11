<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Accounting extends Model
{
    public $table = 'accounting';

    public $timestamps = true;

    protected $fillable = ['user_id', 'field_1', 'field_2', 'field_3', 'field_4', 'field_5'];

    public function user()
    {
        return $this->belongsTo('App\User');
    }
}
