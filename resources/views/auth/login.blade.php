@extends('layouts.master')


@section('content')
    <div class="row flex-center min-vh-100 py-6">
        <div class="col-sm-10 col-md-8 col-lg-7 col-xl-6 col-xxl-5">

            <!-- Logo -->
            <a class="d-flex flex-center mb-4" href="{{ url('/') }}">
                <img class="me-2" src="{{ asset('assets/img/favicons/favicon.ico') }}" alt="LearnIt Logo" width="58" />
                <span class="font-sans-serif fw-bolder fs-5 d-inline-block"style="color:white;">
                    ERP
                </span>
            </a>

            <!-- Card -->
            <div class="card shadow-lg">
                <div class="card-body p-4 p-sm-5">

                    <!-- Header -->
                    <div class="row flex-between-center mb-2">
                        <div class="col-auto">
                            <h5>تسجيل الدخول</h5>
                        </div>
                        <div class="col-auto fs--1 text-600">
                            <span class="mb-0">او</span>
                            <span><a href="{{ route('register') }}">إنشاء حساب جديد</a></span>
                        </div>
                    </div>

                    <!-- Form -->
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <input class="form-control" id="email" type="email" name="email"
                                value="{{ old('email') }}" placeholder="البريد الالكتروني" required autofocus
                                autocomplete="username" />
                        </div>
                        <div class="mb-3">
                            <input class="form-control" id="password" type="password" name="password"
                                placeholder="كلمة المرور" required autocomplete="current-password" />
                        </div>

                        <div class="row flex-between-center">
                            <div class="col-auto">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="remember_me" name="remember" />
                                    <label class="form-check-label mb-0" for="remember_me">ذكرني</label>
                                </div>
                            </div>
                            <div class="col-auto">
                                @if (Route::has('password.request'))
                                    <a class="fs--1" href="{{ route('password.request') }}">هل نسيت كلمة المرور؟</a>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-primary d-block w-100 mt-3" type="submit">تسجيل الدخول</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
