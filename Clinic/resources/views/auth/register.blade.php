@extends('layouts.master')
@section('title',"register")
@section('content')
 <div class="container">
            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="fw-bold my-4 h4">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a class="text-decoration-none" href="./index.html">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">register</li>
                </ol>
            </nav>
            <div class="d-flex flex-column gap-3 account-form mx-auto mt-5">
                <form class="form" action="{{route('auth.register.post')}}"  novalidate  method="POST" enctype="multipart/form-data">
                    @csrf
                <div class="form-items">
                        <div class="mb-3">
                            <label class="form-label required-label" for="name">Name</label>
                            <input type="text" class="form-control" id="name"  name="name" required>
                            <x-alert key="name"/>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required-label" for="phone">Phone</label>
                            <input type="tel" class="form-control"  name="phone" id="phone" required>
                     <x-alert key="phone"/>
                        </div>
                         <div class="mb-3">
                            <label class="form-label required-label" for="image">Image</label>
                            <input type="file" class="form-control"  name="image" id="image" accept="image/*" required>
                          <x-alert key="image"/>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required-label" for="email">Email</label>
                            <input type="email" class="form-control" name="email" id="email" required>
                              <x-alert key="email"/>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required-label" for="password">password</label>
                            <input type="password" class="form-control" name="password" id="password" required>
                            <x-alert key="password"/>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required-label" for="password">password Confirmation</label>
                            <input type="password" class="form-control" name="password_confirmation" id="password_confirmation" required>
                            <x-alert key="password_confirmation"/>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Create account</button>
                </form>
                <div class="d-flex justify-content-center gap-2">
                    <span>already have an account?</span><a class="link" href="{{route('auth.login')}}"> login</a>
                </div>
            </div>

        </div>
        @endsection