@extends('layouts.guest')

@section('title', 'Sign up')

@section('content')
    <div class="auth-main v1 bg-grd-primary">
        <div class="auth-wrapper">
            <div class="auth-form">
                <div class="card my-5">
                    <div class="card-body">
                        <form action="{{ route('register.store') }}" method="post">
                            @csrf
                            <div class="text-center">
                                <img src="{{ asset('images/favicon.svg') }}" alt="images" class="img-fluid mb-4" />
                                <h4 class="f-w-500 mb-1">Register with your email</h4>
                                <p class="mb-4">Already have an Account? <a href="{{ route('login.show') }}"
                                        class="link-primary">Log in</a></p>
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                            <div class="form-group mb-3">
                                <input type="text" class="form-control" name="name" value="{{ old('name') }}"
                                    placeholder="Name" required />
                            </div>
                            <div class="form-group mb-3">
                                <input type="email" class="form-control" name="email" value="{{ old('email') }}"
                                    placeholder="Email Address" required />
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" class="form-control" name="password" value="{{ old('password') }}"
                                    placeholder="Password" required />
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" class="form-control" name="password_confirmation"
                                    value="{{ old('password_confirmation') }}" placeholder="Confirm Password" required />
                            </div>
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary">Create Account</button>
                            </div>
                            @include('partials.social')  
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
