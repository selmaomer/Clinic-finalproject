@extends('layouts.master')
@section('title', "Majors")

@section('content')
<div class="container">
  <nav style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb" class="fw-bold my-4 h4">
    <ol class="breadcrumb justify-content-center">
      <li class="breadcrumb-item">
        <a class="text-decoration-none" href="{{ url('/') }}">Home</a>
      </li>
      <li class="breadcrumb-item">
        <a class="text-decoration-none" href="{{ route('front.doctors.index') }}">Doctors</a>
      </li>
      <li class="breadcrumb-item active" aria-current="page">
        
      </li>
    </ol>
  </nav>

  <div class="doctors-grid row gap-3 justify-content-center">
    @forelse ($doctors as $doctor)
      <div class="card p-2" style="width: 18rem;">
        <img src="{{$doctor->imgUrl()}}" class="card-img-top rounded-circle card-image-circle"
                        alt="major">
        <div class="card-body d-flex flex-column gap-2 justify-content-center">
          <h4 class="card-title fw-bold">{{ $doctor->name }}</h4>
          <h6 class="card-subtitle text-muted">{{ $doctor->major->name }}</h6>
          <a href="{{ route('front.doctors.show', $doctor->id) }}" class="btn btn-outline-primary card-button">
            Book an appointment
          </a>
        </div>
      </div>
    @empty
      <h1 class="text-center">No doctors found.</h1>
    @endforelse
  </div>

  @if($doctors->hasPages())
    <nav class="mt-5" aria-label="navigation">
      <div class="d-flex justify-content-center">
        {{ $doctors->links() }}
      </div>
    </nav>
  @endif

</div>
@endsection
