@extends('admin.layouts.master')
@section('title', 'Edit Appointment')

@section('admin-content')


<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Appointment</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('admin.appointment.index') }}" class="btn btn-secondary">Back to Appointments</a>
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
                    <form action="{{ route('admin.appointment.update', $appointment->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="patient_name">Patient Name</label>
                            <input type="text" name="patient_name" class="form-control" value="{{ old('patient_name', $appointment->patient_name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="patient_email">Patient Email</label>
                            <input type="email" name="patient_email" class="form-control" value="{{ old('patient_email', $appointment->patient_email) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="patient_phone">Patient Phone</label>
                            <input type="text" name="patient_phone" class="form-control" value="{{ old('patient_phone', $appointment->patient_phone) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="appointment_date">Appointment Date</label>
                            <input type="date" name="appointment_date" class="form-control" value="{{ old('appointment_date', optional($appointment->appointment_date ? \Carbon\Carbon::parse($appointment->appointment_date) : null)->format('Y-m-d')) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="doctor_id">Doctor</label>
                            <select name="doctor_id" class="form-control" required>
                                <option value="">-- Select Doctor --</option>
                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor->id }}" {{ $appointment->doctor_id == $doctor->id ? 'selected' : '' }}>
                                        {{ $doctor->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

            <div class="form-group">
  <label for="status">Status</label>
                 <select name="status" class="form-control" required>
    @foreach ($statuses::cases() as $status)
        <option value="{{ $status->value }}" {{ $appointment->status === $status ? 'selected' : '' }}>
            {{ ucfirst(strtolower($status->name)) }}
        </option>
    @endforeach
</select>

                        </div>

                        <button type="submit" class="btn btn-primary">Update Appointment</button>
                    </form>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
