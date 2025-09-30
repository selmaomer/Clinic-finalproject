<?php

namespace App\Http\Controllers\Admin;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Enums\AppointmentEnums;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;

class AdminAppointmentController extends Controller
{
    public function index(){
       $statuses = AppointmentEnums::class;
       $doctors=Doctor::all();
        $appointments=Appointment::query();
       if(request()->has('search')){
        $appointments->where('patient_name', 'like', '%' . request('search') . '%')
        ->orWhere('patient_phone','like',"%".request()->search."%");
            }
  $appointments = $appointments->latest()->paginate(10)->withQueryString();
     return view('admin.pages.appointment.index',compact('appointments','doctors','statuses'));
  }
   public function edit(Appointment $appointment){
        $statuses = AppointmentEnums::class;
        $doctors=Doctor::all();
     return view('admin.pages.appointment.edit',compact('appointment','doctors','statuses'));
  }
  public function create()
    {
       $doctors = Doctor::all();
      $statuses = AppointmentEnums::class;

    return view('admin.pages.appointment.create', compact('doctors', 'statuses'));
    }

    public function store(CreateAppointmentRequest $request)
    {
        $data=$request->validated(); 
        $data['status'] = AppointmentEnums::from((int) $data['status']);
          Appointment::create($data);
        return redirect()->route('admin.appointment.index')->with('success', 'Record added successfully!');
    
    }
     public function show(Appointment $appointment)
    {
          return view('admin.pages.appointment.show', compact('appointment'));
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment)

{
    $data = $request->validated();
    $data['status'] = AppointmentEnums::from((int)$request->status);

    $appointment->update($data); 

    return redirect()->route('admin.appointment.index')
                     ->with('success', 'Appointment updated successfully.');
}



 public function destroy(Appointment $appointment)
{
   
   
    $appointment->delete(); 

    return redirect()->route('admin.appointment.index')->with('success', 'Appointment deleted successfully');
}

}

