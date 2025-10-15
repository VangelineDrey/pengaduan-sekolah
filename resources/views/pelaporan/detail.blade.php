@extends('admin.layouts.master')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @if(Session::has('message'))
            <div class="alert alert-success">
                {{Session::get('message')}}
            </div>
            @endif

            <div class="card">
                <div class="card-header"><b>Detail Laporan</b>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        Nama Pelapor: <b>{{$pelaporan->siswa->nama}}</b><br>
                        NISN: <b>{{$pelaporan->siswa->nisn}}</b><br>
                        Kategori: <b>{{$pelaporan->kategori->ket_kategori}}</b><br>
                        Lokasi: <b>{{$pelaporan->lokasi}}</b><br>
                        Status:
                        @if (empty(App\Models\Aspirasi::where('pelaporan_id', $pelaporan->id)->latest()->first()->status))
                        <b><span class="px-3 bg-success text-white"></span></b>
                        @else
                        <b><span class="px-3 bg-success text-white">{{App\Models\Aspirasi::where('pelaporan_id', $pelaporan->id)->latest()->first()->status}}</span></b><br>
                        @endif<br>
                        Laporan: <b>{{$pelaporan->keterangan}}</b><br>
                        Foto: <br><img src="{{asset('image')}}/{{$pelaporan->foto}}" width="50%">
                    </div>

                    <div class="form-group">
                        Tanggapan:<br>
                        @foreach(App\Models\Aspirasi::where('pelaporan_id', $pelaporan->id)->get() as $aspirasi)
                        <b>{{$aspirasi->created_at}} - {{$aspirasi->feedback}}</b><br>
                        @endforeach
                    </div>
                    <div class="form-group">
                        <a href="{{route('aspirasi.show',[$pelaporan->id])}}"><button class="btn btn-primary">Beri Tanggapan</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection