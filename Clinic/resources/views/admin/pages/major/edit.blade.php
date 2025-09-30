@extends('admin.layouts.master')
@section('title', 'Edit Doctor')
@section('admin-content')

<div class="content-wrapper">
     <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Doctor</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.major.index') }}" class="btn btn-secondary">Back to List</a>
                </div>
            </div>
        </div>
    </section>
   
    <section class="content">
        <div class="container-fluid">

          
             @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card card-primary">
                <div class="card-body">
                    <form action="{{ route('admin.major.update', $major->slug) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                      
                        <div class="form-group">
                            <label for="name">Major Name</label>
                            <input type="text" name="name" class="form-control" value="{{$major->name}}" >
                            <x-alert key="name"/>
                        </div>
                       
                                      
                       
                       
<div class="form-group">
    <label for="image">Doctor Image</label><br>
<img src="{{ $major->imageUrl() }}" alt="{{ $major->name }}" width="80">    <input type="file" name="image" class="form-control-file">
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
