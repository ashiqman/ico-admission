<?php

namespace App\Http\Controllers;

use App\AdmitCardSetting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name_of_course' => 'required|string|max:255',
            'name_of_institution' => 'required|string|max:255',
            'session' => 'required|string|max:255',
        ]);
    }

    // public function getDashboardSetting()
    // {
    //     $title = "Dashboard settings";

    //     $setting = AdmitCardSetting::where('status',true)->first();

    //     return view('admin.pages.admin.dashboard')->with(compact('title', 'setting'));
    // }

    public function getAdmitCardSetting()
    {
        $title = "Admit card settings";

        $setting = AdmitCardSetting::where('status',true)->first();

        return view('admin.pages.admin.admitcard-settings')->with(compact('title', 'setting'));
    }

    public function postAdmitCardSetting(Request $request)
    {
        $this->validator($request->all())->validate();

        $logoOneFileName = "";
        if ($request->hasFile('logo1')) {
            $logoOne = $request->file('logo1');
            $logoOneName = time(). '-' . mt_rand(100001,1000000) . '.' . $logoOne->getClientOriginalExtension();
            $logoOne->move(storage_path('app/setting-files'), $logoOneName);

            $logoOneFileName = 'setting-files/' . $logoOneName;

        }

        $logoTwoFileName = "";
        if ($request->hasFile('logo2')) {
            $logoTwo = $request->file('logo2');
            $logoTwoName = time(). '-' . mt_rand(100001,1000000) . '.' . $logoTwo->getClientOriginalExtension();
            $logoTwo->move(storage_path('app/setting-files'), $logoTwoName);

            $logoTwoFileName = 'setting-files/' . $logoTwoName;
        }

        $adminSignFileName = "";
        if ($request->hasFile('admin-sign')) {
            $adminSign = $request->file('admin-sign');
            $adminSignName = time() . '-' . mt_rand(100001,1000000) . '.' . $adminSign->getClientOriginalExtension();
            $adminSign->move(storage_path('app/setting-files'), $adminSignName);

            $adminSignFileName = 'setting-files/' . $adminSignName;
        }

        $directorSignFileName = "";
        if ($request->hasFile('director-sign')) {
            $directorSign = $request->file('director-sign');
            $directorSignName = time() . '-' . mt_rand(100001,1000000) . '.' . $directorSign->getClientOriginalExtension();
            $directorSign->move(storage_path('app/setting-files'), $directorSignName);

            $directorSignFileName = 'setting-files/' . $directorSignName;
        }

        AdmitCardSetting::deactivate_all_setting();
        $data = $request->all();

        $settingParam = array(
            'title' => 'Admit card setting for current session',
            'name_of_course' => $data['name_of_course'],
            'name_of_institution' => $data['name_of_institution'],
            'session' => $data['session'],
            'exam_date' => $data['exam_date'],
            'exam_time' => $data['exam_time'],
            'exam_center' => $data['exam_center'],
            'logo_one' => $logoOneFileName == "" ? (!empty($data['logo_one_old']) ? $data['logo_one_old'] : "") : $logoOneFileName,
            'logo_two' => $logoTwoFileName == "" ? (!empty($data['logo_two_old']) ? $data['logo_two_old'] : "") : $logoTwoFileName,
            'admin_signature' => $adminSignFileName == "" ? (!empty($data['admin_signature_old']) ? $data['admin_signature_old'] : "") : $adminSignFileName,
            'director_signature' => $directorSignFileName == "" ? (!empty($data['director_signature_old']) ? $data['director_signature_old'] : "") : $directorSignFileName
        );

        AdmitCardSetting::insert_entry($settingParam);

        return redirect('/admitcard-settings')->with('status', 'Admit card settings updated successfully.');
    }
}