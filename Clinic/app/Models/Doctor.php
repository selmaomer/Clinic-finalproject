<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    /** @use HasFactory<\Database\Factories\DoctorsFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'major_id',
        'image',
        'email',
        
    ];
    public function major(){
        return $this->belongsTo(Major::class);
    }
    public function imgUrl(){
       $image=$this->image;
       if(!file_exists(public_path("front/assets/images/doctors/".$image))|| $image=null){
        return asset("front/assets/images/doctors/major.jpg");
       }
      return asset("front/assets/images/doctors/" . $this->image);
    }
}
