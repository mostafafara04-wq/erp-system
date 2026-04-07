@extends('layouts.panel')

@section('content')
    <div class="container">
        <h2 class="mb-4">تعديل السلفة</h2>

        <form action="{{ route('employee_loans.update', $loan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">الموظف</label>
                <select id="employee_id" name="employee_id" class="form-select select2" required>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" {{ $loan->employee_id == $employee->id ? 'selected' : '' }}>
                            {{ $employee->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">قيمة السلفة</label>
                <input type="number" step="0.01" id="amount" class="form-control" value="{{ $loan->amount }}"
                    disabled>
            </div>

            <div class="mb-3">
                <label for="paid_back_amount" class="form-label">المبلغ المسدد</label>
                <input type="number" step="0.01" name="paid_back_amount" id="paid_back_amount" class="form-control"
                    value="{{ $loan->paid_back_amount }}">
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">الحالة</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="pending" {{ $loan->status === 'pending' ? 'selected' : '' }}>مستحقة</option>
                    <option value="partial" {{ $loan->status === 'partial' ? 'selected' : '' }}>مسددة جزئيًا</option>
                    <option value="settled" {{ $loan->status === 'settled' ? 'selected' : '' }}>مسددة بالكامل</option>
                </select>
            </div>

            <button type="submit" class="btn btn-falcon-primary">تحديث</button>
            <a href="{{ route('employee_loans.index') }}" class="btn btn-secondary">رجوع</a>
        </form>
    </div>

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
    <style>

        .select2-container {
            width: 100% !important;
        }

        /* Light mode */

        html:not(.dark) .select2-container--default .select2-selection--single {

            background-color: #fff;
            border: 1px solid #ced4da;
            height: 38px;
            padding: 6px 12px;
            border-radius: 0.375rem;
            color: #212529;
            display: flex;
            align-items: center;

        }

        html:not(.dark) .select2-container--default .select2-selection--single .select2-selection__rendered {

            color: #212529;

        }

        html:not(.dark) .select2-dropdown {

            background-color: #fff;
            border: 1px solid #ced4da;

        }

        html:not(.dark) .select2-results__option {

            color: #212529;

        }

        html:not(.dark) .select2-results__option--highlighted {

            background-color: #e9ecef !important;

        }

        html:not(.dark) .select2-container--default .select2-selection--single .select2-selection__placeholder {

            color: #6c757d;

        }



        /* ========== Dark mode (Falcon) ========== */

        html.dark .select2-container--default .select2-selection--single {

            background-color: #0b1727;
            border: 1px solid rgba(255, 255, 255, .15);
            color: #d8e2ef;
            height: 38px;
             border-radius: 0.375rem;
        }

        html.dark .select2-container--default .select2-selection--single .select2-selection__rendered {

            color: #d8e2ef;

        }

        html.dark .select2-dropdown {

            background-color: #0b1727;
            border: 1px solid rgba(255, 255, 255, .15);

        }

        html.dark .select2-results__option {

            color: #d8e2ef;

        }

        html.dark .select2-results__option--highlighted {

            background-color: #132238 !important;

        }

        html.dark .select2-container--default .select2-selection--single .select2-selection__placeholder {

            color: #9da9bb;

        }
    </style>
@endsection
