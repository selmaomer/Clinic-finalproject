@extends('admin.layouts.master')
@section('title','Majors')
@section('admin-content')
<div class="content-wrapper">
    
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Majors</h1>
                </div>
            <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.major.create') }}" class="btn btn-primary">New Major</a>
                </div>
            </div>
        </div>
            </section>

    <section class="content">
               <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header">
                    <div class="card-tools">
                        <form action="{{ route('admin.major.index') }}" method="GET">
                            <div class="input-group input-group" style="width: 250px;">
             <input type="text" name="search" value="{{ request()->has('search') ? request('search') : '' }}" class="form-control float-right" placeholder="Search">
             <a href="{{route('admin.major.index')}}" class="  btn btn-success ml-2">reset</a>
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th width="60">ID</th>
                                <th width="80">Image</th>
                                <th>Name</th>
                                <th>Doctor Count</th>
                                <th>Created At</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                           @forelse ($majors as $major)
    <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
<img src="{{ $major->imageUrl() }}" class="img-circle" width="50" height="50">                                             
                                    </td>
                                    <td>{{ $major->name }}</td>
                                    <td>{{ $major->doctors_count?? '0' }}</td>
                                    <td>{{ $major->created_at }}</td>
                                    <td>
                                        <a href="{{ route('admin.major.show', $major->slug) }}" class="btn btn-info btn-sm" title="View Major">
                                         <i class="fas fa-eye"></i>
                                              </a>
                                        <a href="{{ route('admin.major.edit', $major->slug) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{route('admin.major.destroy', $major->slug)}}" class="d-inline" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
   
@empty
<tr>
    <td colspan="6" class="text-center text-muted">No majors found.</td>
</tr>
@endforelse
                         
                               
                          
                        </tbody>
                    </table>
                </div>

                <div class="m-2 p-2 d-flex justify-content-center">
                    {{ $majors->links() }}
                </div>
            </div>
        </div>
       
    </section>
   </div>
@endsection
