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

                    <div class="mb-4 text-sm text-muted">
                        يرجى تأكيد الدخول بإدخال الكود من تطبيق المصادقة (Google Authenticator أو Authy).
                    </div>

                    <!-- Validation Errors -->
                    <x-validation-errors class="mb-4" />

                    <!-- Form -->
                    <form method="POST" action="{{ route('two-factor.login') }}">
                        @csrf

                        <div class="mb-3">
                            <x-label for="code" value="الكود" />
                            <x-input id="code" class="form-control" type="text" inputmode="numeric" name="code"
                                autofocus autocomplete="one-time-code" />
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary d-block w-100 mt-3">
                                تأكيد الدخول
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
