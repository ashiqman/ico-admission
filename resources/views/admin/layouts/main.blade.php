<!DOCTYPE html>
<html>
	@include('admin.includes.head')
	<body class="hold-transition skin-blue sidebar-mini">
		<div class="wrapper">
			@include('admin.includes.header')
	
			<!--Menu Left Sidebar-->
			@if(\Illuminate\Support\Facades\Auth::user()->hasRole('admin'))
			   @include('admin.includes.menu')
			@endif

			@if(\Illuminate\Support\Facades\Auth::user()->hasRole('student'))
			    @include('admin.includes.menu-student')
			@endif


			<!-- Content -->
			@yield('content')

			  <!-- Footer -->
			@include('admin.includes.footer')

			@include('admin.includes.sidebar')
		</div>	

		@include('admin.includes.foot')

	</body>
</html>


