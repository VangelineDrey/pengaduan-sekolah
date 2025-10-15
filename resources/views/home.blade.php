@extends('admin.layouts.master')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Selamat Datang {{ Auth::user()->name }}!</h4>
                    @if (session('status'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') }}
                    </div>
                    @endif

                    Ayo Mulai Berikan Feedback ke Aspirasi para Siswa!
                </div>
            </div>
        </div>
    </div>
</div>

@endsection