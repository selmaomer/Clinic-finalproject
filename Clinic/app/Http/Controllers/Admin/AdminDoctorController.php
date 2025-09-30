<?php

namespace App\Http\Controllers\Admin;

use App\Models\Major;
use App\Models\Doctor;
use App\Models\Doctors;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\CreateDoctorRequest;
use App\Http\Requests\CreateDoctorupdateRequest;
use App\Http\Requests\UpdateDoctorRequest;

class AdminDoctorController extends Controller
{
    
    public function index()
    {
       $doctors=Doctor::query();
       if(request()->has('search')){
        $doctors->where('name', 'like', '%' . request('search') . '%')
        ->orWhere('phone','like',"%".request()->search."%");
            }
$doctors = $doctors->latest()->paginate(10)->withQueryString();
        return view('admin.pages.doctor.index',compact('doctors'));
    }

    
    public function create()
    {
          $majors = Major::all();  
        return view('admin.pages.doctor.create', compact('majors')); 
    }

   
    public function store(CreateDoctorRequest $request)
    {
        $data=$request->validated(); 
        
        if ($request->hasFile('image')) {
            $imageName = uploadImage($data['image'],'doctors');
            $data['image']=$imageName ?? 'default.jpg';
                   }
        Doctor::create($data);
        return redirect()->route('admin.doctor.index')->with('success', 'Record added successfully!');
    
    }
    
    
    public function edit(string $id)
    {

    $doctor = Doctor::findOrFail($id);
    $majors = Major::all(); 

    return view('admin.pages.doctor.edit', compact('doctor', 'majors'));
}
   



    public function update(UpdateDoctorRequest $request, $id)
{
    $doctor = Doctor::findOrFail($id);
    $data = $request->validated();

    if ($request->hasFile('image')) {
        $newImage = $request->file('image')->getClientOriginalName();

              if ($doctor->image === $newImage) {
            return back()->with('error', 'The image already exists.');
        }

          $oldImagePath = public_path('front/assets/images/doctors/' . $doctor->image);
        if (file_exists($oldImagePath) && $doctor->image !== 'default.jpg') {
            unlink($oldImagePath);
        }

        $imageName = uploadImage($request->file('image'), 'doctors');
        $data['image'] = $imageName;
    }

       $doctor->update($data);

    return redirect()->route('admin.doctor.index')->with('success', 'Doctor updated successfully.');
}


    public function destroy(Doctor $doctor)
{
   
    if ($doctor->image && $doctor->image !== 'default.jpg') {
        $imagePath = public_path('front/assets/images/doctors/' . $doctor->image);

        if (file_exists($imagePath)) {
            unlink($imagePath); 
        }
    }
    $doctor->delete(); 

    return redirect()->route('admin.doctor.index')->with('success', 'Doctor deleted successfully');
}
}
