<?php

namespace App\Http\Controllers\Front;

use App\Models\Major;
use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DoctorController extends Controller
{
   public function index($major_id=null)
  {
    if ($major_id) {
        $doctors = Doctor::where("major_id", $major_id)->paginate(12);
          $currentMajor = Major::find($major_id);
    } else {
        $doctors = Doctor::paginate(12);
    }

    return view("doctors", compact("doctors"));
}

        public function show(Doctor $doctor){
           return view('doctor-details', compact('doctor'));
        }
}
