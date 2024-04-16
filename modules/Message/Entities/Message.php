<?php

namespace Modules\Message\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Auth\Entities\User;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'message_template_id', 'groups'
    ];

    public function template()
    {
        return $this->belongsTo(MessageTemplate::class, 'message_template_id');
    }

    public function selectedGroups()
    {
        $groups = json_decode($this->groups);

        $groupNames = Group::with('users')->whereIn('id', $groups)->pluck('name')->toArray();

        return [
            'groups' => implode(',', $groupNames),
            'users' => GroupUser::whereIn('group_id', $groups)->count()
        ];
    }

    // protected static function newFactory()
    // {
    //     return \Modules\Message\Database\factories\MessageFactory::new();
    // }
}
