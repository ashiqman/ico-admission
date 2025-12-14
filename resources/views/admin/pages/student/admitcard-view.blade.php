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
        
        p{
            font-weight:800;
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

    }
</style>
@section('content')

        <!-- Content Wrapper. Contains page content -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Admitcard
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
                                        @if(!empty($admitSetting))
                                            <img src="{{URL::asset('storage/app/'.$admitSetting->logo_one)}}" alt="Logo"
                                                 width="100px"
                                                 style="padding-top: 15px; margin-bottom:10px;"/>
                                        @else
                                            <img src="{{url('public/images/ico.png')}}" alt="Image" width="100px"
                                                 style="padding-top: 15px; margin-bottom:10px;"/>
                                        @endif
                                    </div>
                                    <div class="title-name col-md-8 col-sm-8">
                                        @if(!empty($admitSetting))
                                            <h4 class="text-center">{!! $admitSetting->name_of_institution !!}</h4>
                                        @else
                                            <h4 class="text-center">INSTITUTE OF COMMUNITY OPHTHALMOLOGY,<br>
                                                CHITTAGONG EYE INFIRMARY AND TRAINING COMPLEX CAMPUS<br>
                                                PAHARTALI, CHITTAGONG – 4202
                                            </h4>
                                        @endif

                                    </div>
                                    <!-- <div class="col-md-2 col-sm-2">
                                <img src="{{url('public/images/Logo-CMU.png')}}" alt="Image" width="100px" />
                            </div> -->
                                </div>
                            </div>
                        </div>

                        <div class="">
                            <div class="row">
                                @if(!empty($admitSetting))
                                    <p class="text-center callout callout-info">
                                        Admit Card<br>
                                        {{ $admitSetting->name_of_course }}<br>
                                        Session: {{ $admitSetting->session }}
                                    </p>
                                @else
                                    <p class="text-center callout callout-info">
                                        Admit Card<br>
                                        Bachelor of Science in Optometry<br>
                                        Session: 2019-2020
                                    </p>
                                @endif
                            </div>
                        </div>
                        <!-- ******* EXPERIENCE CONTENT******* -->
                        <div class="">
                            <div class="row">
                                <div class="col-md-12">
                                    <img src="{{URL::asset('storage/app/'.$userPicture)}}" class="pull-right"
                                         width="150px">
                                    <table class="table experience" style="width: 75%">
                                        <tr>
                                            <td>Roll No</td>
                                            <td>{{ $user->username }}</td>
                                        </tr>
                                        <tr>
                                            <td>Applicant Name</td>
                                            @if(!empty($user))
                                                <td>{{ $user->name }}</td>
                                            @endif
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
                                            <td>Applicant Signature</td>
                                            <td><img src="{{URL::asset('storage/app/'.$userSignature)}}" alt="Image"
                                                     width="150px" /></td>
                                        </tr>
                                    </table>

                                    <table class="table experience" style="width: 100%">
                                        @if(!empty($admitSetting))
                                            <tr>
                                                <td>Examination Date:</td>
                                                <td>{{ date('d-m-Y', strtotime($admitSetting->exam_date)) }}</td>
                                                
                                            </tr>
                                            <tr>
                                                <td>Time:</td>
                                                <td>{{ date('h:i A',strtotime($admitSetting->exam_time)) }}</td>
                                            </tr>
                                            <tr>
                                                <td>Center:</td>
                                                <td>{!! $admitSetting->exam_center !!}</td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td>Examination Date:</td>
                                                <td>25 th November, 2019</td>
                                            </tr>
                                            <tr>
                                                <td>Time:</td>
                                                <td>8:00 am</td>
                                            </tr>
                                            <tr>
                                                <td>Center:</td>
                                                <td>Chittagong Eye Infirmary and Training Complex Campus, Pahartali,
                                                    Chittagong-
                                                    4202.
                                                </td>
                                            </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>Instruction for applicants:</h4>
                                    <table class="table experience">
                                        <tr>
                                            <td>
                                                <ol>
                                                    <li>Candidates have to print and bring the admit card during
                                                        examination and preserve the same
                                                        for future use
                                                    </li>
                                                    <li>Candidates have to use black ink ball point pen for MCQ Test.
                                                    </li>
                                                    <li>Candidates will not carry Calculator, Mobile Phone, Smart Watch
                                                        or any other electronic devices in examination hall.
                                                    </li>
                                                    <li>Candidates will not bring more than one copy of admit card or
                                                        any other paper in the
                                                        examination hall.
                                                    </li>
                                                    <li>Candidates shall report to the examination center 1 hour prior
                                                        to start of examination. No
                                                        candidates will be allowed to enter examination hall after the
                                                        examination has started.
                                                    </li>
                                                </ol>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-centered text-center" style="margin-top: 0px">
                                        <tr>
                                            <td>
                                                @if(!empty($admitSetting))
                                                    <img src="{{URL::asset('storage/app/'.$admitSetting->admin_signature)}}"
                                                         alt="Image" width="100px"/>
                                                @else
                                                    <img src="{{url('public/images/js-admin-officer-sign.png')}}"
                                                         alt="Image" width="100px"/>
                                                @endif

                                            </td>
                                            <td>&nbsp;&nbsp;&nbsp;</td>
                                            <td>
                                                @if(!empty($admitSetting))
                                                    <img src="{{URL::asset('storage/app/'.$admitSetting->director_signature)}}"
                                                         alt="Image" width="100px"/>
                                                @else
                                                    <img src="{{url('public/images/js-admin-officer-sign.png')}}"
                                                         alt="Image" width="100px"/>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <p class="text-center">Authorised Person<br>(Admin)</p>
                                            </td>
                                            <td>&nbsp;&nbsp;&nbsp;</td>
                                            <td>
                                                <p>Director, ICO</p>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- /.col -->
</div>

</section>
<!-- /.content -->
</div>

@stop