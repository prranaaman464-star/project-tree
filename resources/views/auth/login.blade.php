@extends('layouts.app')
@section('content')
<div class="container">
    <h1 class="text-center">Login Page</h1>
    @if (session('fail'))
        <div class="alert alert-danger mt-2">
            {{ session('fail') }}
        </div>
    @endif

    <form method="POST" action="{{route('login')}}">
        @csrf
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input type="email" class="form-control" name="email" id="exampleInputEmail1" aria-describedby="emailHelp">
            @error('email')
                <div class="alert alert-danger mt-2">{{$message}}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" name="password" id="exampleInputPassword1">
            @error('password')
                <div class="alert alert-danger mt-2">{{$message}}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection