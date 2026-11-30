@extends('layouts.auth.app')
@section('content')
    <div class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100 fmxw-500">
        <div class="text-center text-md-center mb-4 mt-md-0">
            <h1 class="mb-0 h3">Sign in to our platform</h1>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}" class="mt-4">
            @csrf
            <div class="form-group mb-4">
                <label for="email">Your Email</label>
                <div class="input-group">
                    <input type="email" name="email" class="form-control" placeholder="example@company.com" id="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                </div>
            </div>
            <div class="form-group mb-4">
                <label for="password">Your Password</label>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" class="form-control" id="password" autocomplete="current-password" required>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-top mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                    <label class="form-check-label mb-0" for="remember">Remember me</label>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-gray-800">Sign in</button>
            </div>
        </form>
    </div>
@endsection