@extends('admin.layouts.master')
@section('title', 'Appointment Details')

@section('admin-content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Appointment Details</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.appointment.index') }}" class="btn btn-secondary">Back to Appointments</a>
                    <a href="{{ route('admin.appointment.edit', $appointment->id) }}" class="btn btn-primary">Edit Appointment</a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card card-info">
                <div class="card-body">
                    <div class="row">
                        
                        <div class="col-md-6">
                            <strong>Patient Name:</strong>
                            <p>{{ $appointment->patient_name }}</p>
                        </div>
                    
                        <div class="col-md-6">
                            <strong>Patient Email:</strong>
                            <p>{{ $appointment->patient_email }}</p>
                        </div>

                       <div class="col-md-6">
                            <strong>Patient Phone:</strong>
                            <p>{{ $appointment->patient_phone }}</p>
                        </div>

                       <div class="col-md-6">
                            <strong>Appointment Date:</strong>
                            <p>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F j, Y') }}</p>
                        </div>

                           <div class="col-md-6">
                            <strong>Doctor:</strong>
                            <p>{{ $appointment->doctor->name ?? 'N/A' }}</p>
                        </div>
                        
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <p>{{ ucfirst(strtolower($appointment->status->name ?? $appointment->status)) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
