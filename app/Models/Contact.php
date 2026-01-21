<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use SoftDeletes;

class Contact extends Model
{
    use HasFactory;
    protected $fillable = ['first_name', 'last_name', 'company', 'profile_image'];

    public function emails()
    {
        return $this->hasMany(ContactEmail::class);
    }

    public function phones()
    {
        return $this->hasMany(ContactPhone::class);
    }

    public function customFields()
    {
        return $this->hasMany(ContactCustomField::class);
    }
}
    
