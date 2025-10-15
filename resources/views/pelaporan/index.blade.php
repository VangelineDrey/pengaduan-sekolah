@extends('admin.layouts.master')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        @if(Session::has('message'))
        <div class="alert alert-success">
            {{Session::get('message')}}
        </div>
        @endif
        <div class="col-lg-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">List Laporan
                        <span class="float-right">
                            <a href="{{ route('pelaporan.create') }}">
                                <button class="btn btn-outline-secondary">+ Siswa</button>
                            </a>
                        </span>
                    </h2>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Kategori</th>
                                    <th scope="col">Foto</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Lokasi</th>

                                    <th scope="col">
                                        <center>Laporan</center>
                                    </th>
                                    <th colspan="2">
                                        <center>Action</center>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($pelaporans)>0)
                                @foreach($pelaporans as $key=>$pelaporan)
                                <tr>
                                    <th scope="row">{{$key+1}}</th>
                                    <td>{{$pelaporan->siswa->nama}}</td>
                                    <td>{{$pelaporan->kategori->ket_kategori}}</td>
                                    <td><a href="{{asset('image')}}/{{$pelaporan->foto}}" target="_blank"><img class="rounded" src="{{asset('image')}}/{{$pelaporan->foto}}" width="200" height="200"></a></td>
                                    <td>@if (empty(App\Models\Aspirasi::where('pelaporan_id', $pelaporan->id)->latest()->first()->status))
                                        <b><span class="px-3 bg-success text-white"></span></b>
                                        @else
                                        <b><span class="px-3 bg-success text-white">{{App\Models\Aspirasi::where('pelaporan_id', $pelaporan->id)->latest()->first()->status}}</span></b><br>
                                        @endif
                                    </td>
                                    <td>{{$pelaporan->lokasi}}</td>
                                    <td>{{$pelaporan->keterangan}}</td>
                                    <td>
                                        <a href="{{route('pelaporan.show', [$pelaporan->id])}}"><button class="btn btn-info btn-sm btn-icon-text mr-3">
                                                <i class="typcn typcn-eye"></i></button></a>
                                    </td>
                                    <!-- <td>
                                        <a href="{{route('pelaporan.edit', [$pelaporan->id])}}">
                                            <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">

                                                <i class="typcn typcn-edit btn-icon-append"></i></button>
                                        </a>
                                    </td> -->
                                    <td>
                                        <form action="{{route('pelaporan.destroy',[$pelaporan->id])}}" method="post">
                                            @csrf
                                            {{method_field('DELETE')}}
                                            <button class="btn btn-danger btn-sm btn-icon-text">

                                                <i class="typcn typcn-delete-outline btn-icon-append"></i>
                                            </button>
                                        </form>
                                    </td>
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
        </div>
    </div>
</div>

@endsection