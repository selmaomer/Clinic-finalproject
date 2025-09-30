<?php

namespace App\Models;

use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Major extends Model
{
    /** @use HasFactory<\Database\Factories\MajorFactory> */
    use HasFactory,HasSlug;
   protected $guarded=[];//means all attributes are mass assignable
    protected $fillable = [
        'name',
       'image',
            
    ];
  
    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }
    
    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
     public function doctors(){
        return $this->hasMany(Doctor::class);
    }
    public function imageUrl()
{
    $image = $this->image;
    $path = public_path("front/assets/images/majors/" . $image);
    if (!empty($image) && file_exists($path)) {
        return asset("front/assets/images/majors/" . $image);
    }
    return asset("front/assets/images/majors/major.jpg"); 
}
}
