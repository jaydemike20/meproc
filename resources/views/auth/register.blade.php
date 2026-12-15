@extends('components.Layout')

@section('title', 'Register - mEPROC')

@section('content')
<div class="flex min-h-[80vh] items-center justify-center px-4 py-12">
    <div class="card w-full max-w-md bg-base-100 shadow-xl"> 
        <div class="card-body">
            <h1 class="text-3xl font-bold text-center mb-6">Create Account</h1>

            <form method="POST" action="/register" >
                

                <!-- Procurement Role -->
                <label class="floating-label mb-6">
                    <select name="role" id="role" class="w-full select select-bordered @error('role') select-error @enderror" required>
                        <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select your role</option>
                        <option value="supplier" {{ old('role') === 'supplier' ? 'selected' : '' }}>Supplier</option>
                        <option value="agency_coordinator" {{ old('role') === 'agency_coordinator' ? 'selected' : '' }}>Agency / Coordinator</option>
                    </select>
                    <span class="label-text">Procurement Role</span>
                </label>
                @error('role')
                    <div class="label mt-4 mb-2">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </div>
                @enderror                 

                    <!-- Name -->
                    <label class="floating-label mb-6">
                        <input type="text" name="name" id="name" placeholder="John Doe" value="{{ old('name') }}" class="w-full input input-bordered @error('name') input-error @enderror" required>
                        <span class="label-text">Name</span>
                    </label>
                    @error('name')
                        <div class="label mt-4 mb-2">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                    @enderror   
                    
                    
                    
                    <!-- Email Address -->
                    <label class="floating-label mb-6">
                        <input type="email" name="email" id="email" placeholder="mail@example.com" value="{{ old('email') }}" class="w-full input input-bordered @error('email') input-error @enderror" required>
                        <span class="label-text">Email</span>
                    </label>

                    @error('email')
                        <div class="label mt-4 mb-2">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                    @enderror


                    

                    <!-- Password -->
                    <div class="floating-label mb-6">
                        <input type="password" name="password" id="password" placeholder="********" class="w-full input input-bordered @error('password') input-error @enderror" required>
                        <span class="label-text">Password</span>                     
                    </div>

                    @error('password')
                        <div class="label mt-4 mb-2">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                    @enderror

                    <!-- Confirm Password -->
                    <div class="floating-label mb-6">
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="********" class="w-full input input-bordered" required>
                        <span class="label-text">Confirm Password</span>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-control mt-8">
                        <button type="submit" class="btn btn-primary btn-sm w-full">
                            Register
                        </button>
                    </div>                    
            </form>
            <div class="divider">OR</div>
            <p class="text-center text-sm">Already have an account? <a href="/login" class="link link-primary">Sign in</a></p>

        </div>
    </div>
</div>
@endsection