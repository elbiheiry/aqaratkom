<?php

namespace Modules\Message\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Auth\Entities\User;

class GroupUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id', 'user_id'
    ];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // protected static function newFactory()
    // {
    //     return \Modules\Message\Database\factories\GroupUserFactory::new();
    // }
}
