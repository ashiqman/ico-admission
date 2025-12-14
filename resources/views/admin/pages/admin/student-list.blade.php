@extends('admin.layouts.main')

@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        <i class="fa fa-user"></i> Approved Students List
      </h1>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Approved Students List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                      <th>Sl No</th>
                      <th>Name</th>
                      <th>Admission Roll</th>
                      <th>Phone</th>
                      <th>Email</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $count = 1; ?>
                    @foreach($users as $user)
                        <tr role="row" class="odd">
                            <td data-title="#" class="sorting_1">{{ $loop->iteration }}</td>
                            <td data-title="Name">{{ $user->name }}</td>
                            <td data-title="Roll">{{ $user->username }}</td>
                            <td data-title="Phone">{{ $user->information->mobile }}</td>
                            <td data-title="Phone">{{ $user->email }}</td>
                        </tr>
                    @endforeach

                      </tbody>
                    <tfoot>
                        <tr>
                            <th>Sl No</th>
                            <th>Name</th>
                            <th>Admission Roll</th>
                            <th>Phone</th>
                            <th>Email</th>
                          </tr>
                    </tfoot>
                </table>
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
