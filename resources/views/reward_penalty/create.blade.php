@extends('layouts.panel')

@section('content')
    <div class="container">
        <h2>إضافة مكافأة / جزاء</h2>



        <form action="{{ route('reward-penalty.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">الموظف</label>
                <select id="employee_id" name="employee_id" class="form-select" required></select>
            </div>

            <div class="form-group">
                <label for="type">النوع</label>
                <select name="type" id="type" class="form-control" required>
                    <option value="reward">مكافأة</option>
                    <option value="penalty">جزاء</option>
                </select>
            </div>

            <div class="form-group">
                <label for="amount">المبلغ</label>
                <input type="number" step="0.01" name="amount" id="amount" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="date">التاريخ</label>
                <input type="date" name="date" id="date" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="reason">السبب</label>
                <textarea name="reason" id="reason" class="form-control"></textarea>
            </div>

            <button type="submit" class="btn btn-falcon-primary mt-5">حفظ</button>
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
