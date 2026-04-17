@extends('layouts.custom')

@section('logo')
    <h1 class="text-3xl text-blue-600 font-black">Dashboard Logo</h1>
@endsection

@section('content')
    <x-section-title title="Welcome to the Admin Dashboard" />
    
    <p class="mb-4">This is the main control panel for administrators.</p>
    
    <x-dynamic-button>
        Manage Users
    </x-dynamic-button>
@endsection