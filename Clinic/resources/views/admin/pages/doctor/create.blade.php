@extends('admin.layouts.master')
@section('title', 'Create Doctor')

@section('admin-content')
<div class="content-wrapper">
       <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create New Doctor</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.doctor.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">

             @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
           
            <form action="{{ route('admin.doctor.store') }}"   novalidate  method="POST"  enctype="multipart/form-data">
                @csrf

                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Doctor Information</h3>
                    </div>

                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Doctor Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            <x-alert key="name"/>
                        </div>

                        <div class="form-group">
                            <label for="email">Doctor Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                            <x-alert key="email"/>
                        </div>

                        <div class="form-group">
                            <label for="phone">Doctor Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                           <x-alert key="phone"/>

                        </div>

                        <div class="form-group">
                            <label for="major_id">Select Major</label>
                            <select name="major_id" class="form-control" required>
                                <option value="">-- Select Major --</option>
                                @foreach ($majors as $major)
                                    <option value="{{ $major->id }}" {{ old('major_id') == $major->id ? 'selected' : '' }}>
                                        {{ $major->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="image">Doctor Image</label>
                            <input type="file" name="image" class="form-control-file">
                           <x-alert key="image"/>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Create Doctor</button>
                    </div>
                </div>
            </form>

        </div>
    </section>
</div>
@endsection
