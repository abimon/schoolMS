@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>ID Card</h1>
        <div class="card">
            <h2>{{ $user->name }}</h2>
            <p><strong>Role:</strong> {{ ucfirst(str_replace('_', ' ', $user->role)) }}</p>
            <p><strong>School:</strong> {{ optional($user->school)->name }}</p>
            <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
            <p><strong>Identifier:</strong> {{ $user->identifier ?? 'N/A' }}</p>
            <p class="small">This ID card can be printed for school identification purposes.</p>
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>ID Card</h1>
        <div class="card">
            <h2>{{ $user->name }}</h2>
            <p><strong>Role:</strong> {{ ucfirst(str_replace('_', ' ', $user->role)) }}</p>
            <p><strong>School:</strong> {{ optional($user->school)->name }}</p>
            <p><strong>Identifier:</strong> {{ $user->identifier ?? 'N/A' }}</p>
            <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $user->email ?? 'N/A' }}</p>
        </div>
    </div>
@endsection
