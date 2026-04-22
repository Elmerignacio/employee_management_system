<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialMedia extends Model
{
    protected $primaryKey = 'social_media_id';

    protected $table = 'social_medias';

    protected $fillable = [
        'facebook_url',
        'twitter_url',
        'skype_url',
        'gmail_url',
    ];

    public function employee()
    {
        return $this->hasOne(Employee::class, 'social_media_id', 'social_media_id');
    }
}
