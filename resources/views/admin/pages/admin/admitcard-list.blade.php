@extends('admin.layouts.main')
<style media="print">

    @media print {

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
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>All Approved Students Admitcard</h1>
    </section>

    <div class="pad margin no-print">
        <div class="callout callout-info" style="margin-bottom: 0!important;">
            <h4><i class="fa fa-info"></i> Note:</h4> This page has been enhanced for printing. Click the print button
            at the bottom of the invoice to test.
        </div>
    </div>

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
                    <div class="row">
                        @foreach($users as $user)
                        <div class="col-md-4 col-xs-4">

                                    <div>
                                        @if(!empty($admitSetting))
                                            <h5>
                                                {{ $admitSetting->name_of_course }}<br>
                                                Admission test {{ $admitSetting->session }}</h5>
                                        @else
                                            <h5><b>INSTITUTE OF COMMUNITY OPHTHALMOLOGY</b><br>
                                                Bachelor of Science n Optometry (B.Option)<br>
                                                Admission test 2018-2019</h5>
                                        @endif


                                        <p><b> Name: {{ $user->name }}
                                            <br>Roll No.: {{ $user->username }}</b></p>


                                    </div>
                               
                        
                        </div> 
                        @endforeach
                        <!--<table id="example" class="table table-border">-->
                        <!--    @foreach($users as $user)-->
                        <!--    <tr>-->
                        <!--            <td class="col-md-6">-->
                        <!--                @if(!empty($admitSetting))-->
                        <!--                    <h5><b>{!! $admitSetting->name_of_institution !!}</b><br>-->
                        <!--                        {{ $admitSetting->name_of_course }}<br>-->
                        <!--                        Admission test {{ $admitSetting->session }}</h5>-->
                        <!--                @else-->
                        <!--                    <h5><b>INSTITUTE OF COMMUNITY OPHTHALMOLOGY</b><br>-->
                        <!--                        Bachelor of Science in Optometry (B.Option)<br>-->
                        <!--                        Admission test 2018-2019</h5>-->
                        <!--                @endif-->


                        <!--                <p> Name: {{ $user->name }}-->
                        <!--                    <br>Roll No.: {{ $user->username }}</p>-->


                        <!--            </td>-->
                               
                        <!--    </tr>-->
                        <!--     @endforeach-->
                        <!--</table>-->
                    </div>

                </div>
            </div>
        </div>

    </section>
    <!-- /.content -->
    <div class="clearfix"></div>
</div>
<!-- /.content-wrapper -->

<!-- /.control-sidebar -->
<!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
<div class="control-sidebar-bg"></div>
<!-- ./wrapper -->
@stop