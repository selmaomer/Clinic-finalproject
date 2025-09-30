@extends('admin.layouts.master')
@section('title','Doctors')
@section('admin-content')
<div class="content-wrapper">
    
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Doctors</h1>
                </div>
            <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.doctor.create') }}" class="btn btn-primary">New Doctor</a>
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
                        <form action="{{ route('admin.doctor.index') }}" method="GET">
                            <div class="input-group input-group" style="width: 250px;">
             <input type="text" name="search" value="{{ request()->has('search') ? request('search') : '' }}" class="form-control float-right" placeholder="Search">
             <a href="{{route('admin.doctor.index')}}" class="  btn btn-success ml-2">reset</a>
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
                                <th>Major</th>
                                <th>Phone</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
  @forelse ($doctors as $doctor)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>
        <img src="{{ asset('front/assets/images/doctors/' . $doctor->image) }}" 
             class="img-circle" width="50" height="50">
      </td>
      <td>{{ $doctor->name }}</td>
      <td>{{ $doctor->major->name }}</td>
      <td>{{ $doctor->phone ?? 'N/A' }}</td>
      <td>
        <a href="{{ route('admin.doctor.edit', $doctor->id) }}" class="btn btn-warning btn-sm">
          <i class="fas fa-edit"></i>
        </a>
        <form action="{{ route('admin.doctor.destroy', $doctor->id) }}" class="d-inline" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete?')">
            <i class="fas fa-trash"></i>
          </button>
        </form>
      </td>
    </tr>
    @empty
    <tr>
      <td colspan="6" class="text-center">No Doctors found.</td>
    </tr>
   @endforelse
  </tbody> 
              </table>
                </div>

                <div class="m-2 p-2 d-flex justify-content-center">
                    {{ $doctors->links() }}
                </div>
            </div>
        </div>
       
    </section>
   </div>
@endsection
