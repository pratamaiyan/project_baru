<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Complaint;
class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email'
    ];

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}