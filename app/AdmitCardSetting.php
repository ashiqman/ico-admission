<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AdmitCardSetting extends Model
{
    protected $table = 'admit_card_settings';

    public static function insert_entry($data)
    {
        $setting = new AdmitCardSetting();
        $setting->title = (!empty($data["title"])) ? $data["title"] : '';
        $setting->name_of_course = (!empty($data["name_of_course"])) ? $data["name_of_course"] : '';
        $setting->name_of_institution = (!empty($data["name_of_institution"])) ? $data["name_of_institution"] : '';
        $setting->session = (!empty($data["session"])) ? $data["session"] : '';
        $setting->exam_date = (!empty($data["exam_date"])) ? $data["exam_date"] : '';
        $setting->exam_time = (!empty($data["exam_time"])) ? $data["exam_time"] : '';
        $setting->exam_center = (!empty($data["exam_center"])) ? $data["exam_center"] : '';
        $setting->logo_one = (!empty($data["logo_one"])) ? $data["logo_one"] : '';
        $setting->logo_two = (!empty($data["logo_two"])) ? $data["logo_two"] : '';
        $setting->admin_signature = (!empty($data["admin_signature"])) ? $data["admin_signature"] : '';
        $setting->director_signature = (!empty($data["director_signature"])) ? $data["director_signature"] : '';
        $setting->status = (!empty($data["status"])) ? $data["status"] : true;
        $setting->modified_by = (!empty($data["modified_by"])) ? $data["modified_by"] : Auth::id();

        $setting->save();

        return $setting;
    }

    public static function deactivate_all_setting(){
        AdmitCardSetting::where('status', true)->update(['status'=>false]);
    }
}
