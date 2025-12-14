<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ICO</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="{{ asset("/public/bower_components/bootstrap/dist/css/bootstrap.min.css") }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset("/public/bower_components/font-awesome/css/font-awesome.min.css") }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ asset("/public/bower_components/Ionicons/css/ionicons.min.css") }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset("/public/dist/css/AdminLTE.min.css") }}">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="{{ asset("/public/dist/css/skins/_all-skins.min.css") }}">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <!-- Google Font -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<style>
    fieldset
    {
        border: 1px solid #ddd !important;
        margin: 0;
        xmin-width: 0;
        padding: 10px;
        position: relative;
        border-radius:4px;
        background-color:#f5f5f5;
        padding-left:10px!important;
        margin-bottom: 10px
    }

    legend
    {
        font-size:14px;
        font-weight:bold;
        margin-bottom: 0px;
        width: 35%;
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 5px 5px 5px 10px;
        background-color: #ffffff;
    }

    .form-group{
        margin: 5px 0 5px !important;
    }
    input[type=file] {
        position: relative !important;
        font-size: 12px !important;
        opacity: 1 !important;
    }

    .hide {
        display: none;
    }
</style>

<body class="hold-transition register-page">
<div class="">
    <!-- Content Wrapper. Contains page content -->
    <div class="">
        <!-- Main content -->
        <section class="content">

            <!-- SELECT2 EXAMPLE -->
            <div class="box">
                <div class="text-center col-md-12 col-sm-8">
                    <div class="header">
                        <div class="">
                            <div class="row">
                                <div class="col-md-2 col-sm-2">
                                    <img src="{{url('public/images/ico.png')}}" alt="Image" width="150px" style="padding-top: 15px; margin-bottom:15px;" />
                                </div>
                                <div class="title-name col-md-8 col-sm-8">
                                    <h4 class="text-center">INSTITUTE OF COMMUNITY OPHTHALMOLOGY,<br>
                                        CHITTAGONG EYE INFIRMARY AND TRAINING COMPLEX CAMPUS<br>
                                        PAHARTALI, CHITTAGONG – 4202</h4>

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
                    <div class="row">
                        <div class="register-box-body">
                            <form class="form-horizontal" method="POST" action="{{ route('register') }}">
                                {{ csrf_field() }}
                                <div class="form-row">
                                    <fieldset class="col-md-12">
                                        <legend>General Imformation</legend>

                                        <div class="form-group col-md-6 {{ $errors->has('name') ? ' has-error' : '' }}">
                                            <label for="name">Applicants Full Name</label>
                                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" id="name" placeholder="Full Name" required>
                                            @if ($errors->has('name'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="fullname">Email Address</label>
                                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="john@gmail.com" required>

                                            @if ($errors->has('email'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="father_name">Father's Name</label>
                                            <input type="text" name="father_name" class="form-control" id="father_name" placeholder="Father's Name">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="mother_name">Mother's Name</label>
                                            <input type="text" name="mother_name" class="form-control" id="mother_name" placeholder="Mother's Name">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="gender">Gender</label>
                                            <select id="gender" name="gender" class="form-control">
                                                <option value="Female" selected>Female</option>
                                                <option value="Male">Male</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="blood_group">Blood Group</label>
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
                                        <div class="form-group col-md-4">
                                            <label class="control-label" for="date">Date of Birth</label>
                                            <input class="form-control" id="dob" name="dob" placeholder="DD/MM/YYY" type="text"/>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="mobile">Mobile No</label>
                                            <input type="text" name="mobile" class="form-control" id="mobile" placeholder="Mobile No">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="marital_status">Marital Status</label>
                                            <select id="marital_status" class="form-control">
                                                <option value="Married" selected>Married</option>
                                                <option value="Unmarried">Unmarried</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="pob">Place of Birth</label>
                                            <input type="text" class="form-control" id="pob" name="pob" placeholder="Birth Place">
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
                                    <fieldset class="col-md-12">
                                        <legend>Address</legend>
                                        <div class="form-group col-md-12">
                                            <label for="present_address">PresentAddress</label>
                                            <input type="text" name="present_address" class="form-control" id="present_address" placeholder="1234 Main St">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="permanent_address">Permanent Address </label>
                                            <input type="text" name="permanent_address" class="form-control" id="permanent_address" placeholder="Apartment, studio, or floor">
                                        </div>
                                    </fieldset>
                                </div>


                                <div class="form-row">
                                    <fieldset class="col-md-12">
                                        <legend>Education Information</legend>
                                        <div class="form-group col-md-4">
                                            <label for="name_of_course">Name of Course</label>
                                            <select id="name_of_course" name="name_of_course" class="form-control">
                                                <option value="S.S.C" selected>S.S.C</option>
                                                <option value="O Level">O Level</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="name_of_institution">Name of Institution</label>
                                            <input type="text" name="name_of_institution" class="form-control" id="name_of_institution" placeholder="ABC Institution">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="education_board">Education Board</label>
                                            <select id="education_board" name="education_board" class="form-control">
                                                <option value="Chittagong" selected>Chittagong</option>
                                                <option value="Dhaka">Dhaka</option>
                                                <option value="Khulna">Khulna</option>
                                                <option value="Rajshahi">Rajshahi</option>
                                                <option value="Barisal">Barisal</option>
                                                <option value="Cumilla">Cumilla</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>



                                        <div class="form-group col-md-3">
                                            <label for="roll">Roll</label>
                                            <input type="text" name="roll" class="form-control" id="roll" placeholder="012565">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="reg_no">Reg. No</label>
                                            <input type="text" name="reg_no" class="form-control" id="reg_no" placeholder="0123598">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="year">Year</label>
                                            <input type="number" name="year" id="year"  class="form-control" min="1900" max="2099" step="1" value="2016" />
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="gpa">Total GPA</label>
                                            <input type="text" name="gpa" class="form-control" id="gpa" placeholder="4.50">
                                        </div>


                                        <div class="form-group col-md-4">
                                            <label for="name_of_course_2">Name of Course</label>
                                            <select id="name_of_course_2" name="name_of_course_2" class="form-control">
                                                <option value="H.S.C" selected>H.S.C</option>
                                                <option value="A Level">A Level</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="name_of_institution_2">Name of Institution</label>
                                            <input type="text" name="name_of_institution_2" class="form-control" id="name_of_institution_2" placeholder="ABC Institution">
                                        </div>

                                        <div class="form-group col-md-4">
                                            <label for="education_board_2">Education Board</label>
                                            <select id="education_board_2" name="education_board_2" class="form-control">
                                                <option value="Chittagong" selected>Chittagong</option>
                                                <option value="Dhaka">Dhaka</option>
                                                <option value="Khulna">Khulna</option>
                                                <option value="Rajshahi">Rajshahi</option>
                                                <option value="Barisal">Barisal</option>
                                                <option value="Cumilla">Cumilla</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>


                                        <div class="form-group col-md-3">
                                            <label for="roll_2">Roll</label>
                                            <input type="text" name="roll_2" class="form-control" id="roll_2" placeholder="012565">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="reg_no_2">Reg. No</label>
                                            <input type="text" name="reg_no_2" class="form-control" id="reg_no_2" placeholder="0123598">
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="year_2">Year</label>
                                            <input type="number" name="year_2" id="year_2"  class="form-control" min="1900" max="2099" step="1" value="2016" />
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="gpa_2">Total GPA</label>
                                            <input type="text" name="gpa_2" class="form-control" id="gpa_2" placeholder="4.50">
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="version">Version</label>
                                            <label class="radio-inline"><input type="radio" name="version" value="english" checked>English Version</label>
                                            <label class="radio-inline"><input type="radio" name="version" value="bengali">Bengali Version</label>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="quota">Quota</label>
                                            <label class="radio-inline"><input type="radio" name="quota" value="applied" onclick="show2();" >Applied</label>
                                            <label class="radio-inline"><input type="radio" name="quota" value="n/a" checked onclick="show1();" >N/A</label>

                                            <div id="div1" style="display:none;">
                                                <p>Okay Cool! Here are those two...</p>
                                            </div>

                                        </div>
                                    </fieldset>
                                </div>

                                <div class="form-row">
                                    <fieldset class="col-md-12">
                                        <legend>Guardian Information</legend>
                                        <div class="form-group col-md-4">
                                            <label for="gurdian_name">Guardian Name</label>
                                            <input type="text" name="gurdian_name" class="form-control" id="gurdian_name" placeholder="Gurdian Name">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="relation">Relation</label>
                                            <input type="text" name="relation" class="form-control" id="relation" placeholder="Relation with Applicant">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="gurdian_phone">Phone No</label>
                                            <input type="text" name="gurdian_phone" class="form-control" id="gurdian_phone" placeholder="Gurdian Phone No">
                                        </div>


                                        <div class="form-group col-md-12">
                                            <label for="gur_preaddress">Present Address</label>
                                            <input type="text" name="gur_preaddress" class="form-control" id="gur_preaddress" placeholder="1234 Main St">
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label for="gur_peraddress">Permanent Address </label>
                                            <input type="text" name="gur-gur_peraddress" class="form-control" id="gur_peraddress" placeholder="Apartment, studio, or floor">
                                        </div>
                                    </fieldset>
                                </div><br>

                                <fieldset class="col-md-12">
                                    <legend>File Upload</legend>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="inputGroupFileAddon01">Applicant Signature</span>
                                                </div>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                           aria-describedby="inputGroupFileAddon01">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="inputGroupFileAddon01">Bank Deposit Slip</span>
                                                </div>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                           aria-describedby="inputGroupFileAddon01">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="inputGroupFileAddon01">S.S.C</span>
                                                </div>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                           aria-describedby="inputGroupFileAddon01" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-md-4">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="inputGroupFileAddon01">H.S.C</span>
                                                </div>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                           aria-describedby="inputGroupFileAddon01">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="inputGroupFileAddon01">Others</span>
                                                </div>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" id="inputGroupFile01"
                                                           aria-describedby="inputGroupFileAddon01">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </fieldset>
                                <button type="submit" class="btn btn-primary text-center">Sign up</button>
                            </form>
                            <!-- Default form register -->
                            <br>
                        </div>
                        <!-- /.form-box -->
                        <!-- col-sm-8 -->
                    </div>
                    <!-- /.row -->
                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

</div>
<!-- ./wrapper -->

<!-- jQuery 3 -->
<script src="{{ asset("/public/bower_components/jquery/dist/jquery.min.js") }}"></script>
<!-- jQuery 3 -->
<script src="{{ asset("/public/bower_components/jquery/dist/jquery.min.js") }}"></script>
<!-- Bootstrap 3.3.7 -->
<script src="{{ asset("/public/bower_components/bootstrap/dist/js/bootstrap.min.js") }}"></script>
<!-- DataTables -->
<script src="{{ asset("/public/bower_components/datatables.net/js/jquery.dataTables.min.js") }}"></script>
<script src="{{ asset("/public/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js") }}"></script>
<!-- SlimScroll -->
<script src="{{ asset("/public/bower_components/jquery-slimscroll/jquery.slimscroll.min.js") }}"></script>
<!-- FastClick -->
<script src="{{ asset("/public/bower_components/fastclick/lib/fastclick.js") }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset("/public/dist/js/adminlte.min.js") }}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ asset("/public/dist/js/demo.js") }}"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.4.1/js/bootstrap-datepicker.min.js"></script>
<script>
    $('#dob').datepicker({
        format: 'dd/mm/yyyy'
    });


</script>

<script>
    function show1(){
        document.getElementById('div1').style.display ='none';
    }
    function show2(){
        document.getElementById('div1').style.display = 'block';
    }
</script>
</body>
</html>
