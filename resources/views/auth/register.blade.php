@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body p-5">
                <h1 class="card-title text-center mb-4 fw-bold">Create an Account</h1>

                <form id="registerForm">
                    @csrf
                    <div id="errorMessage" class="alert alert-danger d-none" role="alert"></div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            class="form-control"
                            required 
                            autofocus
                            placeholder="Enter your name"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            id="email" 
                            class="form-control"
                            required
                            placeholder="Enter your email"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            id="password" 
                            class="form-control"
                            required
                            minlength="6"
                            placeholder="Enter your password (min. 6 characters)"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            id="password_confirmation" 
                            class="form-control"
                            required
                            minlength="6"
                            placeholder="Confirm your password"
                        >
                    </div>

                    <button 
                        type="submit" 
                        id="submitBtn"
                        class="btn btn-primary w-100 mb-3"
                    >
                        Register
                    </button>
                </form>

                <div class="text-center">
                    <p class="text-muted mb-0">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">
                            Login here
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('submitBtn');
    const errorDiv = document.getElementById('errorMessage');
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const password_confirmation = document.getElementById('password_confirmation').value;
    
    submitBtn.disabled = true;
    submitBtn.textContent = 'Registering...';
    errorDiv.classList.add('d-none');
    
    try {
        const response = await fetch('{{ route("register") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ name, email, password, password_confirmation })
        });
        
        const data = await response.json();
        
        if (!response.ok) {
            throw new Error(data.message || 'Registration failed');
        }
        
        localStorage.setItem('auth_token', data.token);
        window.location.href = '{{ route("dashboard") }}';
    } catch (error) {
        errorDiv.textContent = error.message || 'Registration failed. Please try again.';
        errorDiv.classList.remove('d-none');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Register';
    }
});
</script>
@endsection
