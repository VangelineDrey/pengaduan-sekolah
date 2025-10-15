@include('admin.layouts.sidebar')
@include('admin.layouts.navbar')
<div class="container-fluid">
    @yield('content')
</div>
<!--/.container-fluid-->
<!--End of main content-->
@include('admin.layouts.footer')