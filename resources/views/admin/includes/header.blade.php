<header class="main-header">
    <!-- Logo -->
    <a href="#" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><b>I</b>CO</span>
        <div class="pull-left image">
            <img src="{{url('public/images/ico.png')}}" class="img-circle" alt="User Image" width="50px">
        </div>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg"><b>ICO</b></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </a>

        <div class="navbar-custom-menu">
            <ul class="nav navbar-nav">
                {{--<!-- User Account: style can be found in dropdown.less -->--}}
                <li class="dropdown user user-menu">
                    <!-- Menu Toggle Button -->
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <!-- The user image in the navbar-->
                        <img src="{{url('public/images/ico.png')}}" class="user-image" alt="User Image">
                        <!-- hidden-xs hides the username on small devices so only the image appears. -->
                        <span class="hidden-xs">@if(!empty(Auth::user())) {{ Auth::user()->name }} @endif</span>
                    </a>
                    <ul class="dropdown-menu">
                        <!-- The user image in the menu -->
                        <li class="user-header">
                            <img src="{{url('public/images/ico.png')}}" class="img-circle" alt="User Image">

                            <p>
                                @if(!empty(Auth::user()))
                                {{ Auth::user()->name }}
                                <small>{{ Auth::user()->email }}</small>
                                @endif
                            </p>
                        </li>
                        <!-- Menu Body -->
                        <!-- Menu Footer-->
                        <li class="user-footer">
                            <div class="pull-left">
                                {{--<a href="{{ url('user/edit') }}" class="btn btn-default btn-flat">Profile</a>--}}
                            </div>
                            <div class="pull-right">
                                <a href="{!!url('/logout')!!}" onclick="event.preventDefault();
                                   document.getElementById('logout-form').submit();"
                                    class="btn btn-default btn-flat"><i class="icon_key_alt"></i> Log
                                    Out</a>

                                <form id="logout-form" action="{{ url('/logout') }}" method="POST"
                                    style="display: none;">
                                    {{ csrf_field() }}
                                </form>
                            </div>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>