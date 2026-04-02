<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'allergens',
        'invitation_slug',
        'coming_to_option_1',
        'coming_to_option_2',
        'coming_to_option_3',
        'coming_to_option_4'
    ];

    public function hasSubmitted(): bool
    {
        return !is_null($this->coming_to_option_1)
            || !is_null($this->coming_to_option_2)
            || !is_null($this->coming_to_option_3)
            || !is_null($this->coming_to_option_4);
    }
}
