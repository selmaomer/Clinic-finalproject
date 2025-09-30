@extends('admin.layouts.master')
@section('title', 'Edit Doctor')
@section('admin-content')

<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Doctor</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.doctor.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Form -->
    <section class="content">
        <div class="container-fluid">

          
             @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card card-primary">
                <div class="card-body">
                    <form action="{{ route('admin.doctor.update', $doctor->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                       <div class="form-group">
                            <label for="name">Doctor Name</label>
                            <input type="text" name="name" class="form-control" value="{{$doctor->name}}" >
                            <x-alert key="name"/>
                        </div>
                       
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{$doctor->phone}}">
                            <x-alert key="phone"/>
                        </div>
                    
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="text" name="email" class="form-control" value="{{$doctor->email}}">
                            <x-alert key="email"/>
                        </div>

                        <div class="form-group">
                            <label for="major_id">Major</label>
                            <select name="major_id" class="form-control" required>
                                <option value="">Select Major</option>
                                @foreach ($majors as $major)
                                    <option value="{{ $major->id }}" {{ $major->id == $doctor->major_id ? 'selected' : '' }}>
                                        {{ $major->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
<div class="form-group">
    <label for="image">Doctor Image</label><br>
<img src="{{ $doctor->imgUrl() }}" alt="{{ $doctor->name }}" width="80">    <input type="file" name="image" class="form-control-file">
    <x-alert key="image"/>
</div>

                        <button type="submit" class="btn btn-success">Update Doctor</button>
                    </form>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
