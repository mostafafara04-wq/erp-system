@extends('layouts.panel')

@section('content')
    <div class="container">
        <h2 class="mb-4">إضافة سلفة جديدة</h2>

        <form action="{{ route('employee_loans.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">الموظف</label>
                <select id="employee_id" name="employee_id" class="form-select" required></select>
            </div>


            <div class="mb-3">
                <label for="amount" class="form-label">المبلغ</label>
                <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="deduction_plan" class="form-label">خطة الخصم</label>
                <select name="deduction_plan" id="deduction_plan" class="form-select" required>
                    <option value="one_time">دفعة واحدة</option>
                    <option value="installments">أقساط</option>
                </select>
            </div>

            <!-- الحقول الإضافية للأقساط -->
            <div id="installments_fields" style="display: none;">
                <div class="mb-3">
                    <label for="installment_amount" class="form-label">قيمة القسط</label>
                    <input type="number" step="0.01" name="installment_amount" id="installment_amount"
                        class="form-control">
                </div>

                <div class="mb-3">
                    <label for="installment_count" class="form-label">عدد الأقساط</label>
                    <input type="number" name="installment_count" id="installment_count" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="installment_frequency" class="form-label">الفترة الزمنية</label>
                    <select name="installment_frequency" id="installment_frequency" class="form-select">
                        <option value="monthly">شهريًا</option>
                        <option value="weekly">أسبوعيًا</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-falcon-primary">حفظ</button>
            <a href="{{ route('employee_loans.index') }}" class="btn btn-secondary">إلغاء</a>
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
            document.getElementById('deduction_plan').addEventListener('change', function() {
                const installmentsFields = document.getElementById('installments_fields');
                if (this.value === 'installments') {
                    installmentsFields.style.display = 'block';
                } else {
                    installmentsFields.style.display = 'none';
                }
            });
        </script>
    @endpush
 
@endsection
