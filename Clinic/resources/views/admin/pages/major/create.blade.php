@extends('admin.layouts.master')
@section('title', 'Create Major')
@section('admin-content')

<div class="content-wrapper">
       <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create New Major</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.major.index') }}" class="btn btn-secondary">Back</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

             @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
           
            <form action="{{ route('admin.major.store') }}"   novalidate  method="POST"  enctype="multipart/form-data">
                @csrf

                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Major Information</h3>
                    </div>

                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Major Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            <x-alert key="name"/>
                        </div>

                       
                        <div class="form-group">
                            <label for="image">Major Image</label>
                            <input type="file" name="image" class="form-control-file">
                           <x-alert key="image"/>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Create Major</button>
                    </div>
                </div>
            </form>

        </div>
    </section>
</div>
@endsection
