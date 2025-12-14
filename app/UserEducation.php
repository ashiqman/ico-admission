<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserEducation extends Model
{
    protected $table = 'user_educations';

    public static function insert_entry($data)
    {
        $education = new UserEducation();
        $education->user_id = (!empty($data["user_id"])) ? $data["user_id"] : '';
        $education->name_of_course = (!empty($data["name_of_course"])) ? $data["name_of_course"] : '';
        $education->name_of_institution = (!empty($data["name_of_institution"])) ? $data["name_of_institution"] : '';
        $education->education_board = (!empty($data["education_board"])) ? $data["education_board"] : '';
        $education->roll = (!empty($data["roll"])) ? $data["roll"] : '';
        $education->reg_no = (!empty($data["reg_no"])) ? $data["reg_no"] : '';
        $education->year = (!empty($data["year"])) ? $data["year"] : '';
        $education->gpa = (!empty($data["gpa"])) ? $data["gpa"] : '';

        $education->save();

        return $education;
    }
}
