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
                    <h2 class="card-title">List Kategori
                        <span class="float-right">
                            <a href="{{ route('kategori.create') }}">
                                <button class="btn btn-outline-secondary">+ Kategori</button>
                            </a>
                        </span>
                    </h2>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">No.</th>
                                    <th scope="col">Kategori</th>
                                    <th scope="col" colspan="2">
                                        <center>Action</center>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(count($kategoris)>0)
                                @foreach($kategoris as $key=>$kategori)
                                <tr>
                                    <th scope="row">{{$key+1}}</th>
                                    <td>{{$kategori->ket_kategori}}</td>
                                    <td>
                                        <a href="{{route('kategori.edit', [$kategori->id])}}">
                                            <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">
                                                <i class="typcn typcn-edit btn-icon-append"></i></button>
                                        </a>
                                    </td>
                                    <td>
                                        <form action="{{route('kategori.destroy',[$kategori->id])}}" method="post">
                                            @csrf
                                            {{method_field('DELETE')}}
                                            <button class="btn btn-danger btn-sm btn-icon-text">

                                                <i class="typcn typcn-delete-outline btn-icon-append"></i>
                                            </button>
                                        </form>
                                    </td>
                                    @endforeach
                                    @else
                                    <td colspan="5">
                                        <b>Tidak ada kategori yang dapat ditampilkan.</b>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection