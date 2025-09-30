<?php

namespace App\Http\Controllers\Admin;

use App\Models\Major;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMajoRequest;
use App\Http\Requests\CreateMajorRequest;
use App\Http\Requests\UpdateMajorRequest;

class AdminMajorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $majors=Major::query();
       if(request()->has('search')){
        $majors->where('name', 'like', '%' . request('search') . '%');

            }
        $majors=$majors->withCount('doctors')->latest()->paginate(10)->withQueryString();
        return view('admin.pages.major.index',compact('majors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
        return view('admin.pages.major.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateMajorRequest $request)
    {
       // dd($request->all());

       $data=$request->validated();

            $imageName = $request->hasFile('image')  ? uploadImage($data['image'],'majors'):"default.png";
            $data['image']=$imageName ?? 'default.jpg';
             $imageName=$imageName;    
            Major::create($data);
            Major::create($data);

    return redirect()->route('admin.major.index')->with('success', 'Major created successfully!');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Major $major)
    {
          return view('admin.pages.major.show', compact('major'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Major $major)
    {
        return view('admin.pages.major.edit',compact('major'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMajorRequest $request, Major $major)
    {
    $data = $request->validated();
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = uploadImage($image, 'majors');

        // delete old image if it's not default
        $oldImagePath = public_path('front/assets/images/major/' . $major->image);
        if (file_exists($oldImagePath) && $major->image !== 'default.jpg') {
            unlink($oldImagePath);
        }

        $data['image'] = $imageName;
    }

    $major->update($data);

    return redirect()->route('admin.major.index')->with('success', 'Major updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Major $major)
    {
       {
   
    if ($major->image && $major->image !== 'default.jpg') {
        $imagePath = public_path('front/assets/images/doctors/' . $major->image);

        if (file_exists($imagePath)) {
            unlink($imagePath); 
        }
    }
    $major->delete(); 

    return redirect()->route('admin.major.index')->with('success', 'Major deleted successfully');
}
    }
}
