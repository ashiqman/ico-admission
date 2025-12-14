@extends('admin.layouts.main')

@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"><i class="fa icon-student"></i>Dashboard</h3>
                    </div><!-- /.box-header -->
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div class="row">

                            <div class="register-box-body">
                                <form method="POST" action="{{ route('setting-submit') }}"
                                    enctype="multipart/form-data">
                                    {{ csrf_field() }}
                                    <fieldset class="col-md-12">
                                        <legend>Header Setting</legend>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label for="Instute">Instute Name</label>
                                                <textarea name="name_of_institution" class="form-control"
                                                    id="name_of_institution"
                                                    placeholder="Institution Name">@if(!empty($setting)){{ $setting->name_of_institution }}@endif</textarea>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="Course">Course Name</label>
                                                <input type="text" name="name_of_course" class="form-control"
                                                    id="name_of_course" placeholder="Bachelor of Science in Optometry"
                                                    value="@if(!empty($setting)){{ $setting->name_of_course }}@endif">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="Session">Session</label>
                                                <input type="text" name="session" class="form-control" id="session"
                                                    placeholder="2019-2022"
                                                    value="@if(!empty($setting)){{ $setting->session }}@endif">
                                            </div>
                                        </div>
                                    </fieldset>

                                    <fieldset class="col-md-12">
                                        <legend>Exam Schedule Setting</legend>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="Exam">Exam Date </label>
                                                <input class="form-control" name="exam_date" id="exam_date" name="dob"
                                                    placeholder="DD/MM/YYY" type="date"
                                                    value="@if(!empty($setting)){{ $setting->exam_date }}@endif" />
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="Time">Time</label>
                                                <input type="text" name="exam_time" class="form-control" id="exam_time"
                                                    placeholder="08:00:00"
                                                    value="@if(!empty($setting)){{ $setting->exam_time }}@endif">
                                            </div>

                                            <div class="form-group col-md-12">
                                                <label for="Center">Center</label>
                                                <textarea name="exam_center" class="form-control" id="exam_center"
                                                    placeholder="Chittagong Eye Infirmary and Training Complex Campus">@if(!empty($setting)){{ $setting->exam_center }}@endif</textarea>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <fieldset class="col-md-12">
                                        <legend>File Upload for Logo</legend>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                @if(!empty($setting))
                                                <div class="img-responsive">
                                                    <img src="{{URL::asset('storage/app/'.$setting->logo_one)}}">
                                                    <input value="{{ $setting->logo_one }}" name="logo_one_old"
                                                        type="hidden">
                                                </div>
                                                @endif
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupFileAddon01">Logo 1
                                                        </span>
                                                    </div>
                                                    <div class="custom-file">
                                                        <input type="file" name="logo1" class="custom-file-input"
                                                            id="logo1" aria-describedby="inputGroupFileAddon01">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group col-md-6">
                                                @if(!empty($setting))
                                                <div class="img-responsive">
                                                    <img src="{{URL::asset('storage/app/'.$setting->logo_two)}}">
                                                    <input value="{{ $setting->logo_two }}" name="logo_two_old"
                                                        type="hidden">
                                                </div>
                                                @endif
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupFileAddon01">Logo
                                                            2</span>
                                                    </div>
                                                    <div class="custom-file">
                                                        <input type="file" name="logo2" class="custom-file-input"
                                                            id="logo2" aria-describedby="inputGroupFileAddon01">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>

                                    <fieldset class="col-md-12">
                                        <legend>File Upload for Signature</legend>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                @if(!empty($setting))
                                                <div class="img-responsive">
                                                    <img src="{{URL::asset('storage/app/'.$setting->admin_signature)}}">
                                                    <input value="{{ $setting->admin_signature }}"
                                                        name="admin_signature_old" type="hidden">
                                                </div>
                                                @endif
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="inputGroupFileAddon01">Admin
                                                            Signature</span>
                                                    </div>
                                                    <div class="custom-file">
                                                        <input type="file" name="admin-sign" class="custom-file-input"
                                                            id="inputGroupFile01"
                                                            aria-describedby="inputGroupFileAddon01">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-group col-md-6">
                                                @if(!empty($setting))
                                                <div class="img-responsive">
                                                    <img
                                                        src="{{URL::asset('storage/app/'.$setting->director_signature)}}">
                                                    <input value="{{ $setting->director_signature }}"
                                                        name="director_signature_old" type="hidden">
                                                </div>
                                                @endif
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"
                                                            id="inputGroupFileAddon01">Director Signature</span>
                                                    </div>
                                                    <div class="custom-file">
                                                        <input type="file" name="director-sign"
                                                            class="custom-file-input" id="inputGroupFile01"
                                                            aria-describedby="inputGroupFileAddon01">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <button type="submit" class="btn btn-primary text-center">Save Settings</button>
                                </form>
                                <!-- Default form register -->
                                <br>
                            </div>
                            <!-- /.form-box -->

                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
@stop

@section('scripts')
@if (session('status'))
<script>
toastr.success("Successfully updated the admit card settings!");
</script>
@endif
@endsection