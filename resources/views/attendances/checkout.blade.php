@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4">تسجيل انصراف</h2>

        <form action="{{ route('attendances.checkout') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="employee_id" class="form-label">الموظف</label>
                <select id="employee_id" name="employee_id" class="form-select" required></select>
            </div>

            <button type="submit" class="btn btn-falcon-warning">تسجيل انصراف</button>
            <a href="{{ route('attendances.index') }}" class="btn btn-secondary">رجوع</a>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#employee_id').select2({
                placeholder: 'اختر الموظف',
                ajax: {
                    url: '{{ route('api.employees.search') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1
            });
        });
    </script>
  
@endpush
