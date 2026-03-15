@extends('layout.default')

@if ($errors->any())
    <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@section('content')
    <div class="container flex flex-col md:flex-row flex-wrap my-6 font-bold lg:mt-8 text-3xl">
        <h1 class="text-gray-900 page-title title-font">
            <span class="base" data-ui-id="page-title-wrapper">Customer Login</span>
        </h1>
    </div>

    {{-- Success and Error Messages Requirement --}}
    <div class="container mb-4">
        @if(session('success'))
            <div class="p-4 mb-4 text-green-700 bg-green-100 rounded-lg">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="p-4 mb-4 text-red-700 bg-red-100 rounded-lg">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="columns container">
        <div class="column main">
            <div id="customer-login-container" class="flex flex-col md:flex-row gap-8">
                
                {{-- LOGIN FORM --}}
                <div class="w-full md:w-1/2 card">
                    <form class="form form-login" action="{{ url('login') }}" method="post" id="customer-login-form">
                        @csrf
                        <fieldset class="fieldset login">
                            <legend class="mb-3">
                                <h2 class="text-xl font-medium title-font text-primary">Login</h2>
                            </legend>
                            <div class="text-secondary-darker mb-8">If you have an account, sign in with your email address.</div>
                            
                            <div class="field mb-4">
                                <label class="label" for="email"><span>Email</span></label>
                                <div class="control">
                                    <input data-test="login-email" name="email" class="form-input w-full" required id="email" type="email">
                                </div>
                            </div>

                            <div class="field mb-4">
                                <label for="pass" class="label"><span>Password</span></label>
                                <div class="control flex items-center border">
                                    <input data-test="login-password" name="password" class="form-input w-full border-none" required id="pass" type="password">
                                </div>
                            </div>

                            <div class="actions-toolbar flex justify-between pt-6 items-center">
                                <button data-test="login-submit" type="submit" class="btn btn-primary"><span>Sign In</span></button>
                                <a class="underline text-secondary text-sm" href="#"><span>Forgot Your Password?</span></a>
                            </div>
                        </fieldset>
                    </form>
                </div>

                {{-- REGISTRATION FORM  --}}
                <div class="w-full md:w-1/2 card">
                    <form action="{{ url('register') }}" method="post" id="customer-register-form">
                        @csrf
                        <h2 class="text-xl font-medium title-font mb-3 text-primary">Register</h2>
                        <div class="text-secondary-darker mb-4">Creating an account has many benefits.</div>
                        
                        <div class="field mb-2">
                            <label class="label"><span>First Name</span></label>
                            <input data-test="register-firstname" name="firstname" class="form-input w-full" required type="text">
                        </div>

                        <div class="field mb-2">
                            <label class="label"><span>Last Name</span></label>
                            <input data-test="register-lastname" name="lastname" class="form-input w-full" required type="text">
                        </div>

                        <div class="field mb-2">
                            <label class="label"><span>Email</span></label>
                            <input data-test="register-email" name="email" class="form-input w-full" required type="email">
                        </div>

                        <div class="field mb-2">
                            <label class="label"><span>Password</span></label>
                            <input data-test="register-password" name="password" class="form-input w-full" required type="password">
                        </div>

                        <div class="field mb-2">
                            <label class="label"><span>Confirm Password</span></label>
                            <input data-test="register-passwordConfirm" name="password_confirmation" class="form-input w-full" required type="password">
                        </div>
                        @error('password')
                            @if(Str::contains($message, 'same as "Password"'))
                                <span class="error-msg text-red-600 text-xs mt-1 block">{{ $message }}</span>
                            @endif
                        @enderror

                        <div class="field mb-4 flex items-center gap-2 mt-4">
                            <input data-test="register-newsletter" name="subscribed" id="newsletter" type="checkbox" value="1">
                            <label for="newsletter" class="label text-sm"><span>Sign Up for Newsletter</span></label>
                        </div>

                        <div class="actions-toolbar pt-2">
                            <button data-test="register-submit" type="submit" class="btn btn-primary w-full">
                                <span>Create an Account</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@stop