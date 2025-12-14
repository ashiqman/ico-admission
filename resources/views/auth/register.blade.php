@extends('layouts.auth')

@section('content')
<form class="form-horizontal container" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="box">
        <div class="text-center col-md-12 col-sm-8">
            <div class="header">
                <div class="">
                    <div class="row">
                        <div class="col-md-2 col-sm-2">
                            <img src="{{url('public/images/ico.png')}}" alt="Image" width="150px"
                                style="padding-top: 15px; margin-bottom:15px;" />
                        </div>
                        <div class="title-name col-md-8 col-sm-8">
                            <h4 class="text-center">INSTITUTE OF COMMUNITY OPHTHALMOLOGY,<br>
                                CHITTAGONG EYE INFIRMARY AND TRAINING COMPLEX CAMPUS<br>
                                PAHARTALI, CHITTAGONG – 4202
                            </h4>
                        </div>
                        <div class="col-md-2 col-sm-2">
                            <!-- <img src="{{url('public/images/Logo-CMU.png')}}" alt="Image" width="100px" /> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="">
                <div class="register-box-body">
                    <div class="form-row">
                        <fieldset class="col-md-12">
                            <legend>General Information</legend>

                            <div class="form-group col-md-6 {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label for="name">Applicants Full Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control" id="name"
                                    placeholder="Full Name" required>
                                @if ($errors->has('name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-6 {{ $errors->has('email') ? ' has-error' : '' }}">
                                <label for="fullname">Email Address</label>
                                <input id="email" type="email" value="{{ old('email') }}" class="form-control"
                                    name="email" value="{{ old('email') }}" placeholder="john@gmail.com" required>

                                @if ($errors->has('email'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-6 {{ $errors->has('father_name') ? ' has-error' : '' }}">
                                <label for="fathername">Father's Name</label>
                                <input type="text" name="father_name" value="{{ old('father_name') }}"
                                    class="form-control" id="father_name" placeholder="Father's Name" required>

                                @if ($errors->has('father_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('father_name') }}</strong>
                                </span>
                                @endif
                            </div>
                            <div class="form-group col-md-6 {{ $errors->has('mother_name') ? ' has-error' : '' }}">
                                <label for="mothername">Mother's Name</label>
                                <input type="text" name="mother_name" value="{{ old('mother_name') }}"
                                    class="form-control" id="mother_name" placeholder="Mother's Name" required>

                                @if ($errors->has('mother_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('mother_name') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div
                                class="form-group col-md-4 {{ $errors->has('permanent_address') ? ' has-error' : '' }}">
                                <label for="inputGender">Gender</label>
                                <select id="gender" name="gender" class="form-control">
                                    <option value="Female" selected>Female</option>
                                    <option value="Male">Male</option>
                                </select>
                            </div>
                            <div
                                class="form-group col-md-4 {{ $errors->has('permanent_address') ? ' has-error' : '' }}">
                                <label for="inputState">Blood Group</label>
                                <select id="blood_group" name="blood_group" class="form-control">
                                    <option value="A+" selected>A+</option>
                                    <option value="A-">A-</option>
                                    <option value="B+">B+</option>
                                    <option value="B-">B-</option>
                                    <option value="O+">O+</option>
                                    <option value="O-">O-</option>
                                    <option value="AB+">AB+</option>
                                    <option value="AB-">AB-</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4 {{ $errors->has('dob') ? ' has-error' : '' }}">
                                <label class="control-label" for="date">Date of Birth</label>
                                <input value="{{ old('dob') }}" class="form-control" id="dob" name="dob"
                                    placeholder="MM/DD/YYYY" type="text" required />

                                @if ($errors->has('dob'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('dob') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-6 {{ $errors->has('mobile') ? ' has-error' : '' }}">
                                <label for="mobile">Mobile No</label>
                                <input type="text" name="mobile" value="{{ old('mobile') }}" class="form-control"
                                    id="mobile" placeholder="Mobile No" required>

                                @if ($errors->has('mobile'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('mobile') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-6">
                                <label for="marital_status">Marital Status</label>
                                <select id="marital_status" value="{{ old('name') }}" name="marital_status"
                                    class="form-control">
                                    <option value="Married" selected>Married</option>
                                    <option value="Unmarried">Unmarried</option>
                                </select>
                            </div>

                            <div class="form-group col-md-6 {{ $errors->has('pob') ? ' has-error' : '' }}">
                                <label for="pob">Place of Birth</label>
                                <input type="text" value="{{ old('pob') }}" class="form-control" id="pob" name="pob"
                                    placeholder="Birth Place" required>

                                @if ($errors->has('pob'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('pob') }}</strong>
                                </span>
                                @endif
                            </div>
                            <div class="form-group col-md-6">
                                <label for="religion">Religion</label>
                                <select id="religion" name="religion" class="form-control">
                                    <option value="Muslim" selected>Muslim</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Christian">Christian</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </fieldset>
                    </div>

                    <div class="form-row">
                        <fieldset class="col-md-12 {{ $errors->has('present_address') ? ' has-error' : '' }}">
                            <legend>Address</legend>
                            <div class="form-group col-md-12">
                                <label for="present_address">PresentAddress</label>
                                <input type="text" name="present_address" value="{{ old('present_address') }}"
                                    class="form-control" id="present_address" placeholder="1234 Main St" required>

                                @if ($errors->has('present_address'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('present_address') }}</strong>
                                </span>
                                @endif
                            </div>
                            <div
                                class="form-group col-md-12 {{ $errors->has('permanent_address') ? ' has-error' : '' }}">
                                <label for="permanent_address">Permanent Address </label>
                                <input type="text" name="permanent_address" value="{{ old('permanent_address') }}"
                                    class="form-control" id="permanent_address"
                                    placeholder="Apartment, studio, or floor" required>

                                @if ($errors->has('permanent_address'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('permanent_address') }}</strong>
                                </span>
                                @endif
                            </div>
                        </fieldset>
                    </div>

                    <div class="form-row">
                        <fieldset class="col-md-12">
                            <legend>Education Information</legend>
                            <div
                                class="form-group col-md-4 {{ $errors->has('permanent_address') ? ' has-error' : '' }}">
                                <label for="name_of_course">Name of Course</label>
                                <select id="name_of_course" name="name_of_course" class="form-control">
                                    <option value="S.S.C" selected>S.S.C</option>
                                    <option value="O Level">O Level</option>
                                </select>
                            </div>

                            <div
                                class="form-group col-md-4 {{ $errors->has('name_of_institution') ? ' has-error' : '' }}">
                                <label for="name_of_institution">Name of Institution</label>
                                <input type="text" name="name_of_institution" value="{{ old('name_of_institution') }}"
                                    class="form-control" id="name_of_institution" placeholder="ABC Institution"
                                    required>

                                @if ($errors->has('name_of_institution'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('name_of_institution') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-4 {{ $errors->has('education_board') ? ' has-error' : '' }}">
                                <label for="education_board">Education Board</label>
                                <select id="education_board" name="education_board" value="{{ old('name') }}"
                                    class="form-control">
                                    <option value="Chittagong" selected>Chittagong</option>
                                    <option value="Dhaka">Dhaka</option>
                                    <option value="Khulna">Khulna</option>
                                    <option value="Rajshahi">Rajshahi</option>
                                    <option value="Barisal">Barisal</option>
                                    <option value="Comilla">Comilla</option>
                                    <option value="Dinajpur">Dinajpur</option>
                                    <option value="Jessore">Jessore</option>
                                    <option value="Sylhet">Sylhet</option>
                                    <option value="Madrasah">Madrasah</option>
                                    <option value="Technical">Technical</option>
                                    <option value="DIBS">DIBS(Dhaka)</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>


                            <div class="form-group col-md-3 {{ $errors->has('roll') ? ' has-error' : '' }}">
                                <label for="roll">Roll</label>
                                <input type="text" name="roll" value="{{ old('roll') }}" class="form-control" id="roll"
                                    placeholder="012565" required>

                                @if ($errors->has('roll'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('roll') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3 {{ $errors->has('reg_no') ? ' has-error' : '' }}">
                                <label for="reg_no">Reg. No</label>
                                <input type="text" name="reg_no" value="{{ old('reg_no') }}" class="form-control"
                                    id="reg_no" placeholder="0123598" required>

                                @if ($errors->has('reg_no'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('reg_no') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3 {{ $errors->has('year') ? ' has-error' : '' }}">
                                <label for="year">Year</label>
                                <input type="number" name="year" id="year" value="{{ old('name') }}"
                                    class="form-control" min="1900" max="2099" step="1" value="2016" required />

                                @if ($errors->has('year'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('year') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3 {{ $errors->has('gpa') ? ' has-error' : '' }}">
                                <label for="gpa">Total GPA</label>
                                <input type="text" name="gpa" value="{{ old('gpa') }}" class="form-control" id="gpa"
                                    placeholder="4.50" required>

                                @if ($errors->has('gpa'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('gpa') }}</strong>
                                </span>
                                @endif
                            </div>


                            <div class="form-group col-md-4 {{ $errors->has('name_of_course_2') ? ' has-error' : '' }}">
                                <label for="name_of_course_2">Name of Course</label>
                                <select id="name_of_course_2" name="name_of_course_2"
                                    value="{{ old('name_of_course_2') }}" class="form-control">
                                    <option value="H.S.C" selected>H.S.C</option>
                                    <option value="A Level">A Level</option>
                                </select>
                            </div>

                            <div
                                class="form-group col-md-4 {{ $errors->has('name_of_institution_2') ? ' has-error' : '' }}">
                                <label for="name_of_institution_2">Name of Institution</label>
                                <input type="text" name="name_of_institution_2"
                                    value="{{ old('name_of_institution_2') }}" class="form-control"
                                    id="name_of_institution_2" placeholder="ABC Institution" required>

                                @if ($errors->has('name_of_institution_2'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('name_of_institution_2') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div
                                class="form-group col-md-4 {{ $errors->has('education_board_2') ? ' has-error' : '' }}">
                                <label for="education_board_2">Education Board</label>
                                <select id="education_board_2" name="education_board_2"
                                    value="{{ old('education_board_2') }}" class="form-control">
                                    <option value="Chittagong" selected>Chittagong</option>
                                    <option value="Dhaka">Dhaka</option>
                                    <option value="Khulna">Khulna</option>
                                    <option value="Rajshahi">Rajshahi</option>
                                    <option value="Barisal">Barisal</option>
                                    <option value="Comilla">Comilla</option>
                                    <option value="Dinajpur">Dinajpur</option>
                                    <option value="Jessore">Jessore</option>
                                    <option value="Sylhet">Sylhet</option>
                                    <option value="Madrasah">Madrasah</option>
                                    <option value="Technical">Technical</option>
                                    <option value="DIBS">DIBS(Dhaka)</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>


                            <div class="form-group col-md-3 {{ $errors->has('roll_2') ? ' has-error' : '' }}">
                                <label for="roll_2">Roll</label>
                                <input type="text" name="roll_2" value="{{ old('roll_2') }}" class="form-control"
                                    id="roll_2" placeholder="012565" required>

                                @if ($errors->has('roll_2'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('roll_2') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3 {{ $errors->has('reg_no_2') ? ' has-error' : '' }}">
                                <label for="reg_no_2">Reg. No</label>
                                <input type="text" name="reg_no_2" value="{{ old('reg_no_2') }}" class="form-control"
                                    id="reg_no_2" placeholder="0123598" required>

                                @if ($errors->has('reg_no_2'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('reg_no_2') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3 {{ $errors->has('year_2') ? ' has-error' : '' }}">
                                <label for="year_2">Year</label>
                                <input type="number" name="year_2" id="year_2" value="{{ old('year_2') }}"
                                    class="form-control" min="1900" max="2099" step="1" value="2016" required />

                                @if ($errors->has('year_2'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('year_2') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-3 {{ $errors->has('gpa_2') ? ' has-error' : '' }}">
                                <label for="gpa_2">Total GPA</label>
                                <input type="text" name="gpa_2" value="{{ old('name') }}" class="form-control"
                                    id="gpa_2" placeholder="4.50" required>

                                @if ($errors->has('gpa_2'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('gpa_2') }}</strong>
                                </span>
                                @endif
                            </div>

                            <div class="form-group col-md-6 {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label for="version">Version</label>
                                <label class="radio-inline"><input type="radio" name="version" value="english"
                                        checked>English Version</label>
                                <label class="radio-inline"><input type="radio" name="version" value="bengali">Bengali
                                    Version</label>
                            </div>
                            <div class="form-group col-md-6 {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label for="quota">Quota</label>
                                <label class="radio-inline"><input type="radio" name="quota" value="applied"
                                        onclick="show2();">Applied</label>
                                <label class="radio-inline"><input type="radio" name="quota" value="n/a" checked
                                        onclick="show1();">N/A</label>

                                <div id="div1" style="display:none;">
                                    <p><a href="{{url('public/images/admission.pdf')}}" target="_blank">View Admission
                                            Procedure</a></p>
                                </div>

                            </div>
                        </fieldset>
                    </div>

                    <div class="form-row">
                        <fieldset class="col-md-12">
                            <legend>Guardian Information</legend>
                            <div class="form-group col-md-4 {{ $errors->has('guardian_name') ? ' has-error' : '' }}">
                                <label for="guardian_name">Guardian Name</label>
                                <input type="text" name="guardian_name" value="{{ old('guardian_name') }}"
                                    class="form-control" id="guardian_name" placeholder="Guardian Name" required>

                                @if ($errors->has('guardian_name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('guardian_name') }}</strong>
                                </span>
                                @endif
                            </div>
                            <div class="form-group col-md-4 {{ $errors->has('relation') ? ' has-error' : '' }}">
                                <label for="relation">Relation</label>
                                <input type="text" name="relation" value="{{ old('relation') }}" class="form-control"
                                    id="relation" placeholder="Relation with Applicant" required>

                                @if ($errors->has('relation'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('relation') }}</strong>
                                </span>
                                @endif
                            </div>
                            <div class="form-group col-md-4 {{ $errors->has('guardian_phone') ? ' has-error' : '' }}">
                                <label for="guardian_phone">Phone No</label>
                                <input type="text" name="guardian_phone" value="{{ old('guardian_phone') }}"
                                    class="form-control" id="guardian_phone" placeholder="Guardian Phone No" required>

                                @if ($errors->has('guardian_phone'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('guardian_phone') }}</strong>
                                </span>
                                @endif
                            </div>


                            <div class="form-group col-md-12 {{ $errors->has('gur_preaddress') ? ' has-error' : '' }}">
                                <label for="gur_preaddress">Present Address</label>
                                <input type="text" name="gur_preaddress" value="{{ old('gur_preaddress') }}"
                                    class="form-control" id="gur_preaddress" placeholder="1234 Main St">

                                @if ($errors->has('gur_preaddress'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('gur_preaddress') }}</strong>
                                </span>
                                @endif
                            </div>
                            <div class="form-group col-md-12 {{ $errors->has('gur_peraddress') ? ' has-error' : '' }}">
                                <label for="gur_peraddress">Permanent Address </label>
                                <input type="text" name="gur_peraddress" value="{{ old('gur_peraddress') }}"
                                    class="form-control" id="gur_peraddress" placeholder="Apartment, studio, or floor">

                                @if ($errors->has('gur_peraddress'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('gur_peraddress') }}</strong>
                                </span>
                                @endif
                            </div>
                        </fieldset>
                    </div>

                    <div class="form-row">
                        <fieldset class="col-md-12">
                            <legend>File Upload</legend>
                            <div class="form-row">
                                <div class="form-group col-md-4 {{ $errors->has('picture') ? ' has-error' : '' }}">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupFileAddon01">Applicant
                                                Picture</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                name="picture" aria-describedby="inputGroupFileAddon01" required>
                                        </div>
                                    </div>
                                    @if ($errors->has('picture'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('picture') }}</strong>
                                    </span>
                                    @endif

                                </div>

                                <div class="form-group col-md-4 {{ $errors->has('signature') ? ' has-error' : '' }}">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupFileAddon01">Applicant
                                                Signature</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                name="signature" aria-describedby="inputGroupFileAddon01">
                                        </div>
                                    </div>
                                    @if ($errors->has('signature'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('signature') }}</strong>
                                    </span>
                                    @endif
                                </div>

                                <div class="form-group col-md-4 {{ $errors->has('bank_deposit') ? ' has-error' : '' }}">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupFileAddon01">Bank Deposit
                                                Slip</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                name="bank_deposit" aria-describedby="inputGroupFileAddon01" required>
                                        </div>
                                    </div>
                                    @if ($errors->has('bank_deposit'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('bank_deposit') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-4 {{ $errors->has('ssc_cert') ? ' has-error' : '' }}">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupFileAddon01">S.S.C</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                name="ssc_cert" aria-describedby="inputGroupFileAddon01" required>
                                        </div>
                                    </div>
                                    @if ($errors->has('ssc_cert'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('ssc_cert') }}</strong>
                                    </span>
                                    @endif
                                </div>

                                <div class="form-group col-md-4 {{ $errors->has('hsc_cert') ? ' has-error' : '' }}">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupFileAddon01">H.S.C</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                name="hsc_cert" aria-describedby="inputGroupFileAddon01" required>
                                        </div>
                                    </div>
                                    @if ($errors->has('hsc_cert'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('hsc_cert') }}</strong>
                                    </span>
                                    @endif
                                </div>

                                <div class="col-md-4 {{ $errors->has('other_img') ? ' has-error' : '' }}">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="inputGroupFileAddon01">Others</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                name="other_img" aria-describedby="inputGroupFileAddon01">
                                        </div>
                                    </div>
                                    @if ($errors->has('other_img'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('other_img') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </fieldset>
                        <button type="submit" class="btn btn-primary text-center">Sign up</button>
                        <h4 class="text-danger">Use valid email address for registration.</h4>
                        <h4 class="text-danger">Uploaded file not be exceeded 1MB.</h4>
                        <h4 class="text-danger">Please be patient for a while after successful registration, username
                            and password will sent to your email address.</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection