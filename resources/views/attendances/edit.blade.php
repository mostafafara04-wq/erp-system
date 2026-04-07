@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold mb-4">تعديل سجل الحضور</h2>

        <form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="employee_id" class="form-label">الموظف</label>
                <select id="employee_id" name="employee_id" class="form-select" required>
                    @if ($attendance->employee)
                        <option value="{{ $attendance->employee->id }}" selected>
                            {{ $attendance->employee->name }} - {{ $attendance->employee->phone }}
                        </option>
                    @endif
                </select>
            </div>

            <div class="mb-3">
                <label for="date" class="form-label">التاريخ</label>
                <input type="date" id="date" name="date" class="form-control" value="{{ $attendance->date }}"
                    required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="check_in" class="form-label">وقت الدخول</label>
                    <input type="time" id="check_in" name="check_in" class="form-control"
                        value="{{ $attendance->check_in }}" required>
                </div>
                <div class="col-md-6">
                    <label for="check_out" class="form-label">وقت الخروج</label>
                    <input type="time" id="check_out" name="check_out" class="form-control"
                        value="{{ $attendance->check_out }}" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">تحديث</button>
            <a href="{{ route('attendances.index') }}" class="btn btn-secondary">إلغاء</a>
        </form>
    </div>
@endsection

@push('scripts')
    <script defer>
        document.addEventListener("DOMContentLoaded", function() {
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
