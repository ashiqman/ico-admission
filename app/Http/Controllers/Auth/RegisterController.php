<?php

namespace App\Http\Controllers\Auth;

use App\RoleUser;
use App\User;
use App\Http\Controllers\Controller;
use App\UserEducation;
use App\UserFile;
use App\UserInformation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;
    

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'father_name' => 'required|string|max:255',
            'picture' => 'required|mimes:jpeg,bmp,png,pdf|max:1024',
            'signature' => 'required|mimes:jpeg,bmp,png,pdf|max:1024',
            'bank_deposit' => 'required|mimes:jpeg,bmp,png,pdf|max:1024',
            'ssc_cert' => 'required|mimes:jpeg,bmp,png,pdf|max:1024',
            'hsc_cert' => 'required|mimes:jpeg,bmp,png,pdf|max:1024',
            'other_img' => 'mimes:jpeg,bmp,png,pdf|max:1024'
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            //'username' => date('y').mt_rand(100001,1000000),
            'username' => User::get_roll_number(),
            'status' => 'inactive',
            'password' => bcrypt($data['generated_password']),
            //'password' => bcrypt(mt_rand(10000001,100000000)),
        ]);

        $roleParam = array(
            'user_id' => $user->id,
            'role_id' => 3
        );

        RoleUser::insert_entry($roleParam);

        $userInfoParam = array(
            'user_id' => $user->id,
            'father_name' => $data['father_name'],
            'mother_name' => $data['mother_name'],
            'gender' => $data['gender'],
            'blood_group' => $data['blood_group'],
            'dob' => date("Y-m-d", strtotime($data['dob'])),
            'mobile' => $data['mobile'],
            'marital_status' => $data['marital_status'],
            'pob' => $data['pob'],
            'religion' => $data['religion'],
            'present_address' => $data['present_address'],
            'permanent_address' => $data['permanent_address'],
            'guardian_name' => $data['guardian_name'],
            'relation' => $data['relation'],
            'guardian_phone' => $data['guardian_phone'],
            'gur_preaddress' => $data['gur_preaddress'],
            'gur_peraddress' => $data['gur_peraddress'],
            'quota' => $data['quota'],
            'version' => $data['version'],
        );

        UserInformation::insert_entry($userInfoParam);

        $userEducationParam = array(
            'user_id' => $user->id,
            'name_of_course' => $data['name_of_course'],
            'name_of_institution' => $data['name_of_institution'],
            'education_board' => $data['education_board'],
            'roll' => $data['roll'],
            'reg_no' => $data['reg_no'],
            'year' => $data['year'],
            'gpa' => $data['gpa'],
        );

        UserEducation::insert_entry($userEducationParam);

        $userEducationParam2 = array(
            'user_id' => $user->id,
            'name_of_course' => $data['name_of_course_2'],
            'name_of_institution' => $data['name_of_institution_2'],
            'education_board' => $data['education_board_2'],
            'roll' => $data['roll_2'],
            'reg_no' => $data['reg_no_2'],
            'year' => $data['year_2'],
            'gpa' => $data['gpa_2'],
        );

        UserEducation::insert_entry($userEducationParam2);

        return $user;

    }

    public function register(Request $request)
    {
        $this->validator($request->all())->validate();
        // $validator = $this->validator($request->all());

        // if ($validator->fails()) {
        //     $this->throwValidationException(
        //         $request, $validator
        //     );
        // }

        $generatedPassword = mt_rand(10000001,100000000);
        $registerRequest = $request->all();
        $registerRequest['generated_password'] = $generatedPassword;
        $user = $this->create($registerRequest);

        if ($request->hasFile('picture')) {
            $pic = $request->file('picture');
            $picName = time(). '-' . mt_rand(100001,1000000) . '.' . $pic->getClientOriginalExtension();
            $pic->move(storage_path('app/student-files'), $picName);

            $picParam = array(
                'user_id' => $user->id,
                'file_key' => 'Picture',
                'file_title' => 'Applicant Picture',
                'file_path' => 'student-files/' . $picName,
                'note' => 'Registration file uploads'
            );
            UserFile::insert_entry($picParam);
        }

        if ($request->hasFile('signature')) {
            $sign = $request->file('signature');
            $signName = time(). '-' . mt_rand(100001,1000000) . '.' . $sign->getClientOriginalExtension();
            $sign->move(storage_path('app/student-files'), $signName);

            $signParam = array(
                'user_id' => $user->id,
                'file_key' => 'Signature',
                'file_title' => 'Applicant Signature',
                'file_path' => 'student-files/' . $signName,
                'note' => 'Registration file uploads'
            );
            UserFile::insert_entry($signParam);
        }

        if ($request->hasFile('bank_deposit')) {
            $deposit = $request->file('bank_deposit');
            $depositName = time() . '-' . mt_rand(100001,1000000) . '.' . $deposit->getClientOriginalExtension();
            $deposit->move(storage_path('app/student-files'), $depositName);

            $depositParam = array(
                'user_id' => $user->id,
                'file_key' => 'Bank_Deposit',
                'file_title' => 'Bank Deposit',
                'file_path' => 'student-files/' . $depositName,
                'note' => 'Registration file uploads'
            );
            UserFile::insert_entry($depositParam);
        }

        if ($request->hasFile('ssc_cert')) {
            $sscCert = $request->file('ssc_cert');
            $sscCertName = time() . '-' . mt_rand(100001,1000000) . '.' . $sscCert->getClientOriginalExtension();
            $sscCert->move(storage_path('app/student-files'), $sscCertName);

            $sscCertParam = array(
                'user_id' => $user->id,
                'file_key' => 'SSC',
                'file_title' => 'SSC Certificate',
                'file_path' => 'student-files/' . $sscCertName,
                'note' => 'Registration file uploads'
            );
            UserFile::insert_entry($sscCertParam);
        }

        if ($request->hasFile('hsc_cert')) {
            $hscCert = $request->file('hsc_cert');
            $hscCertName = time() . '-' . mt_rand(100001,1000000) . '.' . $hscCert->getClientOriginalExtension();
            $hscCert->move(storage_path('app/student-files'), $hscCertName);

            $hscCertParam = array(
                'user_id' => $user->id,
                'file_key' => 'HSC',
                'file_title' => 'HSC Certificate',
                'file_path' => 'student-files/' . $hscCertName,
                'note' => 'Registration file uploads'
            );
            UserFile::insert_entry($hscCertParam);
        }

        if ($request->hasFile('other_img')) {
            $otherImg = $request->file('other_img');
            $otherImgName = time() .'-' . mt_rand(100001,1000000) . '.'  . $otherImg->getClientOriginalExtension();
            $otherImg->move(storage_path('app/student-files'), $otherImgName);

            $otherImgParam = array(
                'user_id' => $user->id,
                'file_key' => 'Others',
                'file_title' => 'Other File',
                'file_path' => 'student-files/' . $otherImgName,
                'note' => 'Registration file uploads'
            );
            UserFile::insert_entry($otherImgParam);
        }


        try{
                $mailData['username'] = $user->username;
                $mailData['password'] = $generatedPassword;
                $mailData['email'] = $user->email;
                Mail::send('email.registration_email', $mailData, function($message) use ($mailData)
                {
                    $message->from('admission_info@icoedu.org', "Institute of Community Ophthalmology");
                    $message->subject("Registration Successful");
                    $message->to($mailData['email']);
                });
        }
        catch(Exception $e){}

        //$this->activationService->sendActivationMail($user);

        return redirect('/login')->with('status', 'We sent you an email with login information.');
    }
}
