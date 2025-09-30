<?php

namespace App\Http\Controllers\Front;

use App\Models\Major;
use App\Models\Doctor;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
public function index(){
    $majors = Major::limit(8)->get(); 
    $doctors = Doctor::with('major')->get();
    return view("home", compact("majors", "doctors"));
}

}
