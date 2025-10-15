<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Aplikasi Pengaduan Sekolah</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{asset('frontend/assets/img/favicon.png')}}" rel="icon">
    <link href="{{asset('frontend/assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Raleway:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{asset('frontend/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('frontend/assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
    <link href="{{asset('frontend/assets/vendor/aos/aos.css')}}" rel="stylesheet">
    <link href="{{asset('frontend/assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
    <link href="{{asset('frontend/assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{asset('frontend/assets/css/main.css')}}" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{asset('search/assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('search/assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
    <link href="{{asset('search/assets/vendor/boxicons/css/boxicons.min.css')}}" rel="stylesheet">
    <link href="{{asset('search/assets/vendor/quill/quill.snow.css')}}" rel="stylesheet">
    <link href="{{asset('search/assets/vendor/quill/quill.bubble.css')}}" rel="stylesheet">
    <link href="{{asset('search/assets/vendor/remixicon/remixicon.css')}}" rel="stylesheet">
    <link href="{{asset('search/assets/vendor/simple-datatables/style.css')}}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href=".{{asset('search/assets/css/style.css')}}" rel="stylesheet">

    <!-- =======================================================
  * Template Name: NiceAdmin - v2.5.0
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-../../template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
======================================================== -->
</head>

<body>
    <!-- ======= Header ======= -->
    <section id="topbar" class="topbar d-flex align-items-center">
        <div class="container d-flex justify-content-center justify-content-md-between">
            <div class="contact-info d-flex align-items-center">
                <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">contact@example.com</a></i>
                <i class="bi bi-telephone-fill d-flex align-items-center ms-4"><span>021-5411202432</span></i>
            </div>
            <div class="social-links d-none d-md-flex align-items-center">
                <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
                <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></i></a>
            </div>
        </div>
    </section><!-- End Top Bar -->

    <header id="header" class="header d-flex align-items-center">

        <div class="container-fluid container-xl d-flex align-items-center justify-content-between">
            <a href="{{ url('/home') }}" class="logo d-flex align-items-center">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <!-- <img src="assets/img/logo.png" alt=""> -->
                <h1>Pengaduan Sekolah<span>.</span></h1>
            </a>
            <nav id="navbar" class="navbar">
                <ul>
                    <li><a href="{{url('/')}}">Home</a></li>
                    <li><a href="{{url('/profile')}}">Profil</a></li>
                    <li><a href="{{url('/data')}}">Search</a></li>
                </ul>
            </nav><!-- .navbar -->

            <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
            <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>

        </div>
    </header><!-- End Header -->
    <!-- End Header -->



    <main id="main" class="main">


        <!-- Recent Sales -->
        <div class="col-12">
            <div class="card recent-sales overflow-auto">

                <div class="filter">
                    <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                            <h6>Filter</h6>
                        </li>

                        <li><a class="dropdown-item" href="#">Today</a></li>
                        <li><a class="dropdown-item" href="#">This Month</a></li>
                        <li><a class="dropdown-item" href="#">This Year</a></li>
                    </ul>
                </div>

                <div class="card-body">
                    <h5 class="card-title">Pengaduan Terbaru <span>| Today</span></h5>
                    <table class="table table-borderless datatable">
                        <thead>
                            <tr>
                                <th scope="col">Kode</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">
                                    <center>Foto</center>
                                </th>
                                <th scope="col">Status</th>
                                <th scope="col">Lokasi</th>

                                <th scope="col">
                                    <center>Laporan</center>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($pelaporans)>0)
                            @foreach($pelaporans as $key=>$pelaporan)
                            <tr>
                                <td>{{$pelaporan->kode}}</td>
                                <td>{{$pelaporan->kategori->ket_kategori}}</td>
                                <td><a href="{{asset('image')}}/{{$pelaporan->foto}}" target="_blank"><img class="rounded" src="{{asset('image')}}/{{$pelaporan->foto}}" width="200" height="200"></a></td>
                                <td>@if (empty(App\Models\Aspirasi::where('pelaporan_id', $pelaporan->id)->latest()->first()->status))
                                    <b><span class="px-3 bg-danger text-white"></span></b>
                                    @else
                                    <b><span class="px-3 bg-success text-white">{{App\Models\Aspirasi::where('pelaporan_id', $pelaporan->id)->latest()->first()->status}}</span></b><br>
                                    @endif
                                </td>
                                <td>{{$pelaporan->lokasi}}</td>
                                <td>{{$pelaporan->keterangan}}</td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="6">
                                    <b>There's no pengaduan to be displayed.</b>
                                </td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
        </div><!-- End Recent Sales -->



        <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

        <!-- Vendor JS Files -->
        <script src="{{asset('search/assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
        <script src="{{asset('search/assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('search/assets/vendor/chart.js/chart.umd.js')}}"></script>
        <script src="{{asset('search/assets/vendor/echarts/echarts.min.js')}}"></script>
        <script src="{{asset('search/assets/vendor/quill/quill.min.js')}}"></script>
        <script src="{{asset('search/assets/vendor/simple-datatables/simple-datatables.js')}}"></script>
        <script src="{{asset('search/assets/vendor/tinymce/tinymce.min.js')}}"></script>
        <script src="{{asset('search/assets/vendor/php-email-form/validate.js')}}"></script>

        <!-- Template Main JS File -->
        <script src="{{asset('search/assets/js/main.js')}}"></script>

</body>

</html>