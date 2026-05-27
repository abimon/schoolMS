@extends('layouts.app')

@section('content')
<div class="card">
    <h1>Register School</h1>
    <form method="POST" action="{{ route('schools.store') }}">
        @csrf
        <label>School Name</label>
        <input class="form-control" type="text" name="name" value="{{ old('name') }}" required />

        <label>Address</label>
        <textarea class="textarea" name="address">{{ old('address') }}</textarea>

        <label>Allowed Modules</label>
        <div>
            @foreach($modules as $module)
            <label><input type="checkbox" name="modules[]" value="{{ $module->id }}" /> {{ $module->name }}</label><br />
            @endforeach
        </div>

        <label>Allowed Curricula</label>
        <div>
            @foreach($curricula as $curriculum)
            <label><input type="checkbox" name="curricula[]" value="{{ $curriculum->id }}" /> {{ $curriculum->name }}</label><br />
            @endforeach
        </div>

        <h2>Administrator Account</h2>
        <div class="row">
            <div class="col-md-4 mb-2">
                <label>Name</label>
                <input class="form-control" type="text" name="administrator[name]" value="{{ old('administrator.name') }}" required />
            </div>

            <div class="col-md-4 mb-2">
                <label>Email</label>
                <input class="form-control" type="email" name="administrator[email]" value="{{ old('administrator.email') }}" required />
            </div>

            <div class="col-md-4 mb-2">
                <label>Phone</label>
                <input class="form-control" type="text" name="administrator[phone]" value="{{ old('administrator.phone') }}" required />
            </div>

            <div class="col-md-4 mb-2">
                <label>Password</label>
                <input class="form-control" type="password" name="administrator[password]" required />
            </div>

        </div>
        <button class="btn btn-primary w-100 mt-3" type="submit">Register School</button>
    </form>
</div>
@endsection