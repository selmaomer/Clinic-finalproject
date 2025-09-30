@extends('admin.layouts.master')
@section('title', 'Appointments')
@section('admin-content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Appointments</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.appointment.create') }}" class="btn btn-primary">New Appointment</a>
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
                        <form action="{{ route('admin.appointment.index') }}" method="GET">
                            <div class="input-group input-group" style="width: 250px;">
             <input type="text" name="search" value="{{ request()->has('search') ? request('search') : '' }}" class="form-control float-right" placeholder="Search">
             <a href="{{route('admin.appointment.index')}}" class="  btn btn-success ml-2">reset</a>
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
                                <th>#</th>
                                <th>Patient</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Doctor</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th width="180">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            @forelse ($appointments as $appointment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $appointment->patient_name }}</td>
                                    <td>{{ $appointment->patient_email }}</td>
                                    <td>{{ $appointment->patient_phone }}</td>
                                    <td>{{ $appointment->doctor->name ?? 'N/A' }}</td>
                                    <td>{{ $appointment->appointment_date }}</td>
                                    <td>
                                                     
            @if ($appointment->status === $statuses::PENDING)
                <span class="badge badge-warning">Pending</span>
           @elseif ($appointment->status === $statuses::CONFIRMED)
            <span class="badge badge-success">Confirmed</span>
         @elseif ($appointment->status === $statuses::CANCELED)
          <span class="badge badge-danger">Canceled</span>
            @elseif ($appointment->status === $statuses::SCHEDULED)
          <span class="badge badge-info">Scheduled</span>
          @endif
           </td>
                                  
                                    <td>
                                        <a href="{{ route('admin.appointment.show', $appointment->id) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.appointment.edit', $appointment->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.appointment.destroy', $appointment->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No appointments found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="m-2 p-2 d-flex justify-content-center">
                    {{ $appointments->links() }}
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
