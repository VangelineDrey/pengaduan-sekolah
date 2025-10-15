@extends('admin.layouts.master')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        @if(Session::has('message'))
        <div class="alert alert-success">
            {{Session::get('message')}}
        </div>
        @endif
        <form class="forms-sample" action="{{route('kategori.update',[$kategori->id])}}" method="post" enctype="multipart/form-data">
            @csrf
            {{method_field('PUT')}}
            <div class="row">
                <div class="col-md-6 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Tambah Kategori</h4>
                            <div class="form-group">
                                <label for="exampleInputUsername1">Kategori</label>
                                <input type="text" class="form-control @error('ket_kategori') is-invalid @enderror" name="ket_kategori" value="{{ $kategori->ket_kategori }}" id="exampleInputUsername1" placeholder="Input Kategori">
                                @error('ket_kategori')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary mr-2">Submit</button>
        </form>
    </div>
</div>
</div>
@endsection