<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RoleUser extends Model
{
    protected $table = 'role_user';
    public $timestamps = false;

    public static function insert_entry($data)
    {
        $roleUser = new RoleUser();
        $roleUser->user_id = (!empty($data["user_id"])) ? $data["user_id"] : '';
        $roleUser->role_id = (!empty($data["role_id"])) ? $data["role_id"] : '';
        $roleUser->save();

        return $roleUser;
    }
}
