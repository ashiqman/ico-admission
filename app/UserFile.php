<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserFile extends Model
{
    protected $table = 'user_files';

    public static function insert_entry($data)
    {
        $file = new UserFile();
        $file->user_id = (!empty($data["user_id"])) ? $data["user_id"] : '';
        $file->file_key = (!empty($data["file_key"])) ? $data["file_key"] : '';
        $file->file_title = (!empty($data["file_title"])) ? $data["file_title"] : '';
        $file->file_path = (!empty($data["file_path"])) ? $data["file_path"] : '';
        $file->note = (!empty($data["note"])) ? $data["note"] : '';

        $file->save();

        return $file;
    }
}
