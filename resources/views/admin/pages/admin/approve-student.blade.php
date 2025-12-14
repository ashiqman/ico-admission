@extends('admin.layouts.main')

@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Students Registration List
      </h1>
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">

          <div class="box">
            <div class="box-header">
              <h3 class="box-title">All Applied Students List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table id="example2" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Sl No</th>
                  <th>Name</th>
                  <th>Admission Roll</th>
                  <th>Email</th>
                  <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php $count = 1; ?>
                @foreach($users as $user)
                    <tr role="row" class="odd">
                        <td data-title="#" class="sorting_1">{{ $loop->iteration }}</td>
                        <td data-title="Name">{{ $user->name }}</td>
                        <td data-title="Roll">{{ $user->username }}</td>
                        <td data-title="Email">{{ $user->email }}</td>
                        <td data-title="Action">
                          <a href="" onclick="changeStatus({{$user->id}})" class="btn btn-success">Active</a>
                          <a href="{{ url('profile-view/'.$user->id) }}" target='_blank' class="btn btn-warning">View</a>
                            <a href="{{ url('user-delete/'.$user->id) }}" onclick="" class="btn btn-danger">Delete</a>
                        </td>                                                                   
                      </tr>
                    @endforeach
                  </tbody>
                <tfoot>
                    <tr>
                        <th>Sl No</th>
                        <th>Name</th>
                        <th>Admission Roll</th>
                        <th>Email</th>
                        <th>Action</th>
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
