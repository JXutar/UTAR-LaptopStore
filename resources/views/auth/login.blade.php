@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="w-100" style="max-width: 400px;">
        <div class="text-center mb-4">
            <h2 style="font-weight: 400; letter-spacing: 2px; color: #212529;">LOGIN</h2>
        </div>
        
        @if($errors->any())
            <div class="alert alert-danger" style="border-radius: 4px; font-size: 0.9rem;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login" class="d-flex flex-column" style="gap: 1.5rem;">
            @csrf
            
            <div>
                <label style="font-size: 0.85rem; color: #666; letter-spacing: 1px; margin-bottom: 0.5rem;">EMAIL</label>
                <input type="email" name="email" class="form-control form-control-lg border-1 shadow-none" style="border-radius: 4px; background-color: #fafafa;" required>
            </div>

            <div>
                <label style="font-size: 0.85rem; color: #666; letter-spacing: 1px; margin-bottom: 0.5rem;">PASSWORD</label>
                <input type="password" name="password" class="form-control form-control-lg border-1 shadow-none" style="border-radius: 4px; background-color: #fafafa;" required>
            </div>

            <div class="d-flex align-items-center mt-2">
                <input type="checkbox" name="remember" id="remember" style="accent-color: #555; width: 16px; height: 16px;">
                <label for="remember" style="font-size: 0.85rem; color: #666; margin-left: 8px;">Remember me</label>
            </div>

            <button type="submit" class="btn btn-lg mt-3" style="background-color: #212529; color: white; border-radius: 4px; font-weight: 500; letter-spacing: 1px;">SIGN IN</button>
        </form>
    </div>
</div>
@endsection