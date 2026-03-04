@extends('layouts.root')

@section('layout')
    @include('partials.leftbar')

    @include('partials.topbar')

    <div class="pc-container">
        <div class="pc-content">

            @yield('content')

        </div>

    </div>
@endsection
