@extends('layouts.custom')

@section('logo')
    <h1 class="text-3xl text-green-600 font-black">Settings Logo</h1>
@endsection

@section('content')
    <x-section-title title="System Settings" />
    
    <p class="mb-4">Configure your application settings here.</p>
    
    <x-dynamic-button>
        Save Changes
    </x-dynamic-button>
@endsection