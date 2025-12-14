<?php

namespace App\Http\Controllers;

use App\AdmitCardSetting;
use App\User;
use App\UserEducation;
use App\UserFile;
use App\UserInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UsersController extends Controller
{
    function getUsers()
    {
        $title = "Users";
        $users = User::where('status','inactive')->orderBy('created_at','DESC')->whereHas('roles' , function($q){
                        $q->where('name', 'student');
                    })->get();
        return view('admin.pages.admin.approve-student')->with(compact('title', 'users'));
//        return User::all();
    }

    function getActiveUsers()
    {
        $title = "Users";
        $users = User::where('status','active')->orderBy('created_at','DESC')->whereHas('roles' , function($q){
            $q->where('name', 'student');
        })->get();
        return view('admin.pages.admin.student-list')->with(compact('title', 'users'));
//        return User::all();
    }


    function getActiveUsersProfileView()
    {
        $title = "Users";
        $users = User::where('status','active')->orderBy('created_at','DESC')->whereHas('roles' , function($q){
            $q->where('name', 'student');
        })->get();
        return view('admin.pages.admin.active-student-profile-list')->with(compact('title', 'users'));
//        return User::all();
    }

    public function get($userId = 0)
    {
        $title = "Student Profile";
        $id = $userId == 0 ? Auth::id() : $userId ;
        $user = User::find($id);
        $userInformation = UserInformation::where('user_id',$id)->first();
        $userEducations = UserEducation::where('user_id',$id)->get();
        $userFiles = UserFile::where('user_id',$id)->get();
        $userPic = UserFile::where('user_id',$id)->where('file_key','Picture')->select('file_path')->first();
        $userPicture = !empty($userPic) ? $userPic->file_path : '';

        return view('admin.pages.student.profile-view')->with(compact('title', 'user','userInformation','userEducations','userFiles','userPicture'));
    }
    
    public function getAdmitCard($userId = 0)
    {
        $title = "Student Admitcard";
        $id = $userId == 0 ? Auth::id() : $userId ;
        $user = User::find($id);
        $userInformation = UserInformation::where('user_id',$id)->first();
        $userSign = UserFile::where('user_id',$id)->where('file_key','Signature')->first();
        $userSignature = !empty($userSign) ? $userSign->file_path : '';
        $userPic = UserFile::where('user_id',$id)->where('file_key','Picture')->select('file_path')->first();
        $userPicture = !empty($userPic) ? $userPic->file_path : '';
        $admitSetting = AdmitCardSetting::where('status',true)->first();


        return view('admin.pages.student.admitcard-view')->with(compact('title', 'user','userInformation','userSignature','userPicture','admitSetting'));
    }

    function getAdmitCards()
    {
        $title = "Users";
        $users = User::where('status','active')->orderBy('created_at','DESC')->whereHas('roles' , function($q){
                        $q->where('name', 'student');
                    })->get();
        $admitSetting = AdmitCardSetting::where('status',true)->first();
        return view('admin.pages.admin.admitcard-list')->with(compact('title', 'users','admitSetting'));
//        return User::all();
    }



    public function changeStatus(Request $request)
    {
        $rules = [
            'id' => 'required',
        ];
        $params = $request->only(array("id"));
        $validator = Validator::make($params, $rules);

        if ($validator->fails())
            return response()->json([ 'status'=> ['code' => 406,'message' => 'Please provide the required field!'], 'response' =>  null ],200);

        $user = User::find($params['id']);
        $user->status = 'active';
        $user->save();


        return response()->json([ 'status'=> ['code' => 200,'message' => 'success'], 'response' =>  null],200);

    }

    public function destroy($id)
    {
        $user = User::find($id);
        //$user->status = 'deleted';
        $user->delete();

        return redirect()->back()
            ->with('status','Student deleted successfully!');
    }
}
