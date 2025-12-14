<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserInformation extends Model
{
    protected $table = 'user_informations';

    public static function insert_entry($data)
    {
        $information = new UserInformation();
        $information->user_id = (!empty($data["user_id"])) ? $data["user_id"] : '';
        $information->father_name = (!empty($data["father_name"])) ? $data["father_name"] : '';
        $information->mother_name = (!empty($data["mother_name"])) ? $data["mother_name"] : '';
        $information->gender = (!empty($data["gender"])) ? $data["gender"] : '';
        $information->blood_group = (!empty($data["blood_group"])) ? $data["blood_group"] : '';
        $information->dob = (!empty($data["dob"])) ? $data["dob"] : '';
        $information->mobile = (!empty($data["mobile"])) ? $data["mobile"] : '';
        $information->marital_status = (!empty($data["marital_status"])) ? $data["marital_status"] : '';
        $information->pob = (!empty($data["pob"])) ? $data["pob"] : '';
        $information->religion = (!empty($data["religion"])) ? $data["religion"] : '';
        $information->present_address = (!empty($data["present_address"])) ? $data["present_address"] : '';
        $information->permanent_address = (!empty($data["permanent_address"])) ? $data["permanent_address"] : '';
        $information->guardian_name = (!empty($data["guardian_name"])) ? $data["guardian_name"] : '';
        $information->relation = (!empty($data["relation"])) ? $data["relation"] : '';
        $information->guardian_phone = (!empty($data["guardian_phone"])) ? $data["guardian_phone"] : '';
        $information->gur_preaddress = (!empty($data["gur_preaddress"])) ? $data["gur_preaddress"] : '';
        $information->gur_peraddress = (!empty($data["gur_peraddress"])) ? $data["gur_peraddress"] : '';
        $information->quota = (!empty($data["quota"])) ? $data["quota"] : '';
        $information->version = (!empty($data["version"])) ? $data["version"] : '';
        $information->save();

        return $information;
    }
}
