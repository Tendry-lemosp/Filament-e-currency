@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="auth-main v1 bg-grd-primary">
        <div class="auth-wrapper">
            <div class="auth-form">
                <div class="card my-5">
                    <div class="card-body">
                        <form action="{{ route('login.authenticate') }}" method="post">
                            @csrf
                            <div class="text-center">
                                <img src="{{ asset('images/favicon.svg') }}" alt="images" class="img-fluid mb-4" />
                                <h4 class="f-w-500 mb-1">Login with your email</h4>
                                <p class="mb-4">Don't have an Account? <a href="{{ route('register.show') }}"
                                        class="link-primary ms-1">Create Account</a></p>
                                @error('email')
                                    <span class="text-red-500">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <input type="email" name="email" class="form-control" id="floatingInput"
                                    placeholder="Email Address" />
                            </div>
                            <div class="form-group mb-3">
                                <input type="password" name="password" class="form-control" id="floatingInput1"
                                    placeholder="Password" />
                            </div>
                            <div class="d-flex mt-1 justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input input-primary" name="remember" type="checkbox"
                                        id="customCheckc1" />
                                    <label class="form-check-label text-muted" for="customCheckc1">Remember me?</label>
                                </div>
                                <a href="#">
                                    <h6 class="f-w-400 mb-0">Forgot Password?</h6>
                                </a>
                            </div>
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary">Login</button>
                            </div>
                            @include('partials.social')
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
