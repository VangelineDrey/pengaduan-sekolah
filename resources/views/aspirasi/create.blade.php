@extends('admin.layouts.master')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        @if(Session::has('message'))
        <div class="alert alert-success">
            {{Session::get('message')}}
        </div>
        @endif
        <form class="forms-sample" action="{{route('aspirasi.store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-header">Beri Tanggapan</div>

                <div class="card-body">

                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">ID Laporan:</label>
                            <input type="text" name="pelaporan_id" class="form-control @error('pelaporan_id') is-invalid @enderror" value="{{$pelaporan->id}}" readonly>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="">Pilih Status</option>
                                <option value="menunggu">Pending</option>
                                <option value="proses">Proses</option>
                                <option value="selesai">Selesai</option>
                                @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{message}}</strong>
                                </span>
                                @enderror
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggapan</label>
                            <input type="text" name="feedback" class="form-control @error('feedback') is-invalid @enderror">
                            @error('feedback')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{$message}}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <button class="btn btn-outline-primary" type="submit">Tambah</button>
                        </div>
                    </div>
        </form>
    </div>
</div>
@endsection