@extends('admin.layouts.main')
<style media="print">

    @media print {
        .watermark {
            width: 100%;
            height: 100vh;
            display: block;
            position: relative;
        }

        .watermark::after {
            content: "";
            background: url("{{url('public/images/ico.png')}}") no-repeat !important;
            background-position: center !important;
            opacity: 0.2;
            top: 0;
            left: 0;
            bottom: 0;
            right: 0;
            position: absolute;
            z-index: 0;
        }

        table {
            margin-bottom: 0px !important;
        }

        .col-sm-1, .col-sm-2, .col-sm-3, .col-sm-4, .col-sm-5, .col-sm-6, .col-sm-7, .col-sm-8, .col-sm-9, .col-sm-10, .col-sm-11, .col-sm-12 {
            float: left;
        }

        .col-sm-12 {
            width: 100%;
        }

        .col-sm-11 {
            width: 91.66666667%;
        }

        .col-sm-10 {
            width: 83.33333333%;
        }

        .col-sm-9 {
            width: 75%;
        }

        .col-sm-8 {
            width: 66.66666667%;
        }

        .col-sm-7 {
            width: 58.33333333%;
        }

        .col-sm-6 {
            width: 50%;
        }

        .col-sm-5 {
            width: 41.66666667%;
        }

        .col-sm-4 {
            width: 33.33333333%;
        }

        .col-sm-3 {
            width: 25%;
        }

        .col-sm-2 {
            width: 16.66666667%;
        }

        .col-sm-1 {
            width: 8.33333333%;
        }
        .print-none{
            display:none !important;
        }

    }
</style>
@section('content')

        <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Profile
            <small>#007612</small>
        </h1>
    </section>
    <!-- Main content -->
    <section class="invoice">
        <!-- Table row -->
        <div class="row">
            <div class="col-xs-12">
                <div class="well">
                    <div class="row">
                        <div class="col-sm-6">
                            <button class="btn-cs btn-sm-cs" onclick="printDiv('printableArea')"><span
                                        class="fa fa-print"></span> Print
                            </button>

                        </div>
                    </div>
                </div>

                <div id="printableArea">

                    <div class="watermark">
                        <div class="header">
                            <div class="">
                                <div class="row">
                                    <div class="col-md-2 col-sm-2">
                                        <img src="{{url('public/images/ico.png')}}" alt="Image" width="100px"
                                             style="padding-top: 15px"/>
                                    </div>
                                    <div class="title-name col-md-8 col-sm-8">
                                        <h4 class="text-center">INSTITUTE OF COMMUNITY OPHTHALMOLOGY,<br>
                                            CHITTAGONG EYE INFIRMARY AND TRAINING COMPLEX CAMPUS<br>
                                            PAHARTALI, CHITTAGONG – 4202</h4>

                                    </div>
                                    <!-- <div class="col-md-2 col-sm-2">
                                    <img src="{{url('public/images/Logo-CMU.png')}}" alt="Image" width="100px" />
                                </div> -->
                                </div>
                            </div>
                        </div>

                        <div class="">
                            <div class="row">
                                <p class="text-center">
                                    Application form for Admission<br>
                                    Bachelor of Science in Optometry<br>
                                    Session: 2020-2021</p>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <img src="{{URL::asset('storage/app/'.$userPicture)}}" class="pull-right profile-image"
                                         width="150px">
                                    <table class="table experience table-responsive" style="width: 55%">
                                        <tr>
                                            <td>Applicant's Name</td>
                                            <td>{{ $user->name }}</td>
                                        </tr>
                                        <tr>
                                            <td>Father's Name</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->father_name }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Mother's Name</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->mother_name }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Gender: @if(!empty($userInformation))
                                                {{ $userInformation->gender }}
                                            @endif</td>
                                            <td>Marital Status: @if(!empty($userInformation))
                                                {{ $userInformation->marital_status }}
                                            @endif</td>
                                        </tr>
                                        <tr>
                                            <td>Date of Birth: @if(!empty($userInformation))
                                                    {{ date('d-m-Y', strtotime($userInformation->dob)) }}
                                                    
                                                @endif </td>
                                            <td>Place of Birth: @if(!empty($userInformation))
                                                    {{ $userInformation->pob }}
                                                @endif</td>
                                        </tr>
                                        <td>Blood Group: @if(!empty($userInformation))
                                                {{ $userInformation->blood_group }}
                                            @endif </td>
                                        <td>Religion: @if(!empty($userInformation))
                                                {{ $userInformation->religion }}
                                            @endif</td>
                                        </tr>
                                        <td>Mobile Number: @if(!empty($userInformation))
                                                {{ $userInformation->mobile }}
                                            @endif </td>
                                        <td>Email: @if(!empty($user))
                                                {{ $user->email }}
                                            @endif</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <h4>Address:</h4>
                                    <table class="table table-bordered" style="width: 100%">
                                        <tr>
                                            <td>Present Address</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->present_address }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Permanent Address</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->permanent_address }}</td>
                                            @endif
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <h4>Education Information:</h4>
                                    <table class="table table-bordered" style="width: 100%">
                                        <tr>
                                            <td>Name Of Course</td>
                                            <td>Name of Institute</td>
                                            <td>Board</td>
                                            <td>Roll No</td>
                                            <td>Reg. No</td>
                                            <td>Year</td>
                                            <td>Total GPA</td>
                                        </tr>
                                        @if(sizeof($userEducations) > 0)
                                            @foreach($userEducations as $education)
                                                <tr>
                                                    <td>{{ $education->name_of_course }}</td>
                                                    <td>{{ $education->name_of_institution }}</td>
                                                    <td>{{ $education->education_board }}</td>
                                                    <td>{{ $education->roll }}</td>
                                                    <td>{{ $education->reg_no }}</td>
                                                    <td>{{ $education->year }}</td>
                                                    <td>{{ $education->gpa }}</td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <table class="table table-bordered" style="width: 100%">
                                        <tr>
                                            <td>Version</td>
                                            @if(!empty($userInformation))
                                                <td style="text-transform: capitalize;">{{ $userInformation->version }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Quota</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->quota }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Guardian Name</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->guardian_name }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Relationship</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->relation }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Phone No</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->guardian_phone }}</td>
                                            @endif
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 col-sm-12">
                                    <h4>Address:</h4>
                                    <table class="table table-bordered" style="width: 100%">
                                        <tr>
                                            <td>Present Address</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->gur_preaddress }}</td>
                                            @endif
                                        </tr>
                                        <tr>
                                            <td>Permanent Address</td>
                                            @if(!empty($userInformation))
                                                <td>{{ $userInformation->gur_peraddress }}</td>
                                            @endif
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            @if(sizeof($userFiles) > 0)
                                @foreach($userFiles as $file)
                                    @if($file->file_key == 'Picture')
                                        @continue;
                                    @else
                                        @if (pathinfo($file->file_path, PATHINFO_EXTENSION) == 'pdf')
                                            <div class="row">
                                                <div class="col-md-12 col-sm-12" style="margin:15px;">
                                                    <div class="col-xs-4">{{ $file->file_title }}</div>
                                                    <div class="col-xs-6">
                                                        <embed src="{{URL::asset('storage/app/'.$file->file_path)}}" width="500px" height="400px" />
                                                    </div>
                                                    <div class="col-xs-2 print-none">
                                                        <label>Download</label>
                                                        <a href="{{URL::asset('storage/app/'.$file->file_path)}}" download><i class="fa fa-download"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="row">
                                                <div class="col-md-12 col-sm-12" style="margin:15px;">
                                                    <div class="col-xs-4">{{ $file->file_title }}</div>
                                                    <div class="col-xs-6">
                                                        <img src="{{URL::asset('storage/app/'.$file->file_path)}}" alt="Image" width="60%"/>
                                                        
                                                    </div>
                                                    <div class="col-xs-2 print-none">
                                                        <label>Download</label>
                                                        <a href="{{URL::asset('storage/app/'.$file->file_path)}}" download><i class="fa fa-download"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        
                                    @endif
                                    @endforeach
                                    @endif

                                                <!-- <div class="row">
                            <div class="col-md-12 col-sm-12">
                              <h4>Bank Deposit Slip:</h4>
                                <table class="table table-bordered" style="width: 100%">
                                    <tr>
                                      <img src="{{url('public/images/ico.png')}}" alt="Image" width="50%" style="padding-top: 15px" />
                                    </tr>           
                                </table>
                            </div>
                      </div>

                      <div class="row">
                        <div class="col-md-12 col-sm-12">
                          <h4>Certificates:</h4>
                            <table class="table table-bordered" style="width: 100%">
                                <tr>
                                  <img src="{{url('public/images/ico.png')}}" alt="Image" width="50%" style="padding-top: 15px" />
                                </tr>  
                                <tr>
                                    <img src="{{url('public/images/ico.png')}}" alt="Image" width="50%" style="padding-top: 15px" />
                                  </tr>        
                            </table>
                        </div>
                      </div> -->

                        </div>

                    </div>

                </div>
            </div>
        </div>
        <!-- /.col -->
    </section>
</div>

</section>
<!-- /.content -->

@stop
