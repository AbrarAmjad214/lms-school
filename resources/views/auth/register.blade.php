@extends('layouts.login_master')

@section('content')
    <div class="page-content login-cover">
        <!-- Main content -->
        <div class="content-wrapper">
            <!-- Content area -->
            <div class="content d-flex justify-content-center align-items-center">
                <!-- Register card -->
                <form class="login-form" method="post" action="{{ route('register') }}" style="width: 100%; max-width: 450px;">
                    @csrf
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <i class="icon-user-plus icon-2x text-info border-info border-3 rounded-round p-3 mb-3 mt-1"></i>
                                <h5 class="mb-1">Create Your Account</h5>
                                <span class="d-block text-muted">Join our School Management System</span>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger alert-styled-left alert-dismissible mb-3">
                                    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                                    <span class="font-weight-semibold">Oops!</span>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- User Type Selection -->
                            <div class="form-group mb-3">
                                <label for="user_type" class="form-label font-weight-500">{{ __('Select Your Role') }} <span class="text-danger">*</span></label>
                                <select id="user_type" class="form-control form-control-lg{{ $errors->has('user_type') ? ' is-invalid' : '' }}" name="user_type" required>
                                    <option value="">-- Choose Your Role --</option>
                                    <option value="teacher" {{ old('user_type') == 'teacher' ? 'selected' : '' }}>👨‍🏫 Teacher</option>
                                    <option value="student" {{ old('user_type') == 'student' ? 'selected' : '' }}>👨‍🎓 Student</option>
                                    <option value="parent" {{ old('user_type') == 'parent' ? 'selected' : '' }}>👨‍👩‍👧 Parent</option>
                                    <option value="accountant" {{ old('user_type') == 'accountant' ? 'selected' : '' }}>💼 Accountant</option>
                                </select>
                                @if ($errors->has('user_type'))
                                    <small class="text-danger d-block mt-2">{{ $errors->first('user_type') }}</small>
                                @endif
                            </div>

                            <!-- Full Name -->
                            <div class="form-group mb-3">
                                <label for="name" class="form-label font-weight-500">{{ __('Full Name') }} <span class="text-danger">*</span></label>
                                <input id="name" type="text" class="form-control form-control-lg{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required autofocus>
                                @if ($errors->has('name'))
                                    <small class="text-danger d-block mt-2">{{ $errors->first('name') }}</small>
                                @endif
                            </div>

                            <!-- Email -->
                            <div class="form-group mb-3">
                                <label for="email" class="form-label font-weight-500">{{ __('Email Address') }} <span class="text-danger">*</span></label>
                                <input id="email" type="email" class="form-control form-control-lg{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
                                @if ($errors->has('email'))
                                    <small class="text-danger d-block mt-2">{{ $errors->first('email') }}</small>
                                @endif
                            </div>

                            <!-- Password -->
                            <div class="form-group mb-3">
                                <label for="password" class="form-label font-weight-500">{{ __('Password') }} <span class="text-danger">*</span></label>
                                <input id="password" type="password" class="form-control form-control-lg{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" placeholder="Minimum 6 characters" required>
                                @if ($errors->has('password'))
                                    <small class="text-danger d-block mt-2">{{ $errors->first('password') }}</small>
                                @endif
                            </div>

                            <!-- Confirm Password -->
                            <div class="form-group mb-3">
                                <label for="password-confirm" class="form-label font-weight-500">{{ __('Confirm Password') }} <span class="text-danger">*</span></label>
                                <input id="password-confirm" type="password" class="form-control form-control-lg" name="password_confirmation" placeholder="Re-enter your password" required>
                            </div>

                            <!-- Register Button -->
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-lg btn-block font-weight-600">
                                    <i class="icon-user-plus mr-2"></i> Create Account
                                </button>
                            </div>

                            <!-- Already have account -->
                            <div class="text-center">
                                <span class="text-muted">Already have an account?</span>
                                <a href="{{ route('login') }}" class="font-weight-600">Sign in here</a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .login-form {
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-control-lg {
            font-size: 1rem;
            padding: 0.75rem 1rem;
        }

        .card {
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
            border: none;
            border-radius: 8px;
        }

        .form-label {
            color: #333;
            font-size: 0.95rem;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,123,255,0.3);
            transition: all 0.3s ease;
        }

        .alert-styled-left {
            border-left: 4px solid #dc3545;
        }
    </style>
@endsection
