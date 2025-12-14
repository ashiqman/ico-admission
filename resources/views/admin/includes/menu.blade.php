  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
      <!-- sidebar: style can be found in sidebar.less -->
      <section class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
              <!-- <div class="pull-left image">
                  <img src="{{url('public/images/ico.png')}}" class="img-circle" alt="User Image">
              </div> -->
              <div class="text-center">
                  <h3><i class="fa fa-tachometer"></i> Dashboard</h3>
              </div>
          </div>
          <!-- search form -->
          <form action="#" method="get" class="sidebar-form">
              <div class="input-group">
                  <input type="text" name="q" class="form-control" placeholder="Search...">
                  <span class="input-group-btn">
                      <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i
                              class="fa fa-search"></i>
                      </button>
                  </span>
              </div>
          </form>
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu" data-widget="tree">
              <li><a href="{{url('/dashboard')}}"><i class="fa fa-tachometer"></i><span>Dashboard</span> </a></li>
              <li><a href="{{url('/approve-student')}}"><i class="fa fa-plus"></i><span>Student Add</span> </a></li>
              <li><a href="{{url('/student-list')}}"><i class="fa fa-certificate"></i><span>Student Approved List</span>
                  </a>
              </li>
              <li><a href="{{url('/admitcard-list')}}"><i class="fa fa-list"></i><span>Student Admitcard List</span>
                  </a></li>
              <li><a href="{{url('/admitcard-settings')}}"><i class="fa fa-cog"></i><span>Admitcard Settings</span> </a>
              </li>
              <li><a href="{{url('/admitcard-view')}}"><i class="fa fa-id-card-o"></i><span>Admitcard View</span> </a>
              </li>
              <li><a href="{{url('/profile-view')}}"><i class="fa fa-user"></i><span>Profile View</span> </a> </li>
              <li><a href="{{url('/active-student-profile-list')}}"><i class="fa fa-group"></i><span>All Active
                          Students</span> </a> </li>
              <!-- <li><a href="{{url('registration')}}"><i class="fa fa-user"></i><span>Registration</span> </a> </li> -->

              <!-- li class="treeview"><a href="/#"><i class="fa fa-gavel"></i><span>Settings</span> <i class="fa fa-angle-left pull-right"></i></a>
              <ul class="treeview-menu">
                  <li><a href="{{url('/student-admitcard-view')}}"><i class="fa icon-teacher"></i><span>Add Signature</span> </a>                   
                  <li><a href="{{url('/student-registration')}}"><i class="fa icon-teacher"></i><span>Registration</span> </a>                   
              </ul>
          </li> -->
          </ul>
      </section>
      <!-- /.sidebar -->
  </aside>