@extends('admin.layouts.master')
@section('title','show')
@section('admin-content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Major: {{ $major->name }}</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.major.index') }}" class="btn btn-secondary">Back to List</a>
                    <a href="{{ route('admin.major.edit', $major->slug) }}" class="btn btn-warning">Edit</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Major Information</h3>
                </div>

                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Name:</div>
                        <div class="col-md-9">{{ $major->name }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Slug:</div>
                        <div class="col-md-9">{{ $major->slug }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Doctor Count:</div>
                        <div class="col-md-9">{{ $major->doctors_count ?? 0 }}</div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Created At:</div>
                        <div class="col-md-9">{{ $major->created_at->format('Y-m-d H:i') }}</div>
                    </div>

                    @if ($major->imageUrl())
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Image:</div>
                        <div class="col-md-9">
                            <img src="{{ $major->imageUrl() }}" alt="{{ $major->name }}" width="120" class="img-thumbnail">
                        </div>
                    </div>
                    @endif

                    @if (!empty($major->description))
                    <div class="row mb-3">
                        <div class="col-md-3 font-weight-bold">Description:</div>
                        <div class="col-md-9">
                            <p>{{ $major->description }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </section>

</div>
@endsection
