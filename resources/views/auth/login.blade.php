@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center row" style="min-height: 80vh;">
    <div class="card col-md-7">
        <h1 class="text-center">Login</h1>
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <label>Email</label>
            <input class="form-control" type="email" name="email" value="{{ old('email') }}" required />

            <label>Password</label>
            <input class="form-control" type="password" name="password" required />

            <label><input type="checkbox" name="remember" /> Remember me</label>

            <button class="btn btn-primary w-100 mt-3" type="submit">Login</button>
        </form>
    </div>
</div>

@endsection