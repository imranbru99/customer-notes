<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientNote extends Model
{
    protected $table = 'client_notes';

    protected $fillable = ['customer', 'note', 'wrote_on', 'warn'];

    protected $casts = ['wrote_on' => 'date', 'warn' => 'boolean'];
}
