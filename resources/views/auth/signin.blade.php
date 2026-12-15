@extends('components.Layout')

@section('title', 'Login - mEPROC')

@section('content')
<div class="flex min-h-[80vh] items-center justify-center px-4 py-12">
    <div class="card w-full max-w-md bg-base-100 shadow-xl">
        <div class="card-body">

            {{-- Heading --}}
            <div class="mb-6 text-center">
                <span class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-primary text-sm font-bold text-primary-content">CG</span>
                <h1 class="text-2xl font-bold">Welcome back</h1>
                <p class="mt-1 text-sm text-base-content/60">Log in to the Modernized Electronic Procurement System</p>
            </div>

            {{-- Session status (e.g. after password reset) --}}
            @if (session('status'))
                <div role="alert" class="alert alert-success mb-6 text-sm">
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <!-- Email Address -->
                <label class="floating-label mb-6">
                    <input type="email" name="email" id="email" placeholder="mail@example.com" value="{{ old('email') }}" class="input input-bordered w-full @error('email') input-error @enderror" required autofocus autocomplete="username">
                    <span class="label-text">Email</span>
                </label>
                @error('email')
                    <div class="label -mt-4 mb-4">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </div>
                @enderror

                <!-- Password -->
                <label class="floating-label mb-6">
                    <input type="password" name="password" id="password" placeholder="********" class="input input-bordered w-full @error('password') input-error @enderror" required autocomplete="current-password">
                    <span class="label-text">Password</span>
                </label>
                @error('password')
                    <div class="label -mt-4 mb-4">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </div>
                @enderror

                <!-- Remember me / Forgot password -->
                <div class="mb-6 flex items-center justify-between text-sm">
                    <label class="label cursor-pointer gap-2 p-0">
                        <input type="checkbox" name="remember" class="checkbox checkbox-primary checkbox-sm" {{ old('remember') ? 'checked' : '' }}>
                        <span class="label-text">Remember me</span>
                    </label>
                    <a href="#" class="link link-primary">Forgot password?</a>
                </div>

                <!-- Submit Button -->
                <div class="form-control">
                    <button type="submit" class="btn btn-primary btn-sm w-full">
                        Log in
                    </button>
                </div>
            </form>

            <div class="divider text-xs">New to the system?</div>

            <p class="text-center text-sm">
                <a href="/register" class="link link-primary font-semibold">Create an account</a>
            </p>
        </div>
    </div>
</div>
@endsection