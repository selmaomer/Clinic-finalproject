<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Traits\ApiResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterRequest;

class AuthController extends Controller
{
    public function register(RegisterRequest $request){
        $data=$request->validated();
        $createUser=User::create($data);
      if(!$createUser){
        return ApiResponseTrait::errorResponse("There was error","500");
      }
      return ApiResponseTrait::successResponse("successfully created","200");
        
    }
}
