<!DOCTYPE html>
<html>
	@include('admin.includes.head')
	<body class="hold-transition skin-green sidebar-mini">
		<div class="wrapper">
			@include('admin.includes.header')
	
			<!--Menu Left Sidebar-->	
			@include('admin.includes.menu')

			<!-- Content -->
			@yield('content')

			  <!-- Footer -->
			@include('admin.includes.footer')

			@include('admin.includes.sidebar')
		</div>	

		@include('admin.includes.foot')

	</body>
</html>


