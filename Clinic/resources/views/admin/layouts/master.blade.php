<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
       <title>@yield('title')</title>
        @include('admin.layouts.head-links')
	</head>
	<body class="hold-transition sidebar-mini">
		<!-- Site wrapper -->
		<div class="wrapper">
			<!-- Navbar -->
			@include('admin.layouts.navbar')
			<!-- Sidebar -->
			
				@include('admin.layouts.sidebar')
			<section>
				@yield('admin-content')
</section>
			</footer>
		</div>
		@include('admin.layouts.scripts')
	</body>
</html>

