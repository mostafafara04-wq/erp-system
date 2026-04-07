@extends('layouts.panel')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">تفاصيل المصروف</h5>
            <a href="{{ route('expenses.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> رجوع
            </a>
        </div>
        <div class="card-body">
            <dl class="row">
                <dt class="col-sm-3">التاريخ:</dt>
                <dd class="col-sm-9">{{ $expense->date }}</dd>

                <dt class="col-sm-3">التصنيف:</dt>
                <dd class="col-sm-9">{{ $expense->category->name }}</dd>

                <dt class="col-sm-3">المبلغ:</dt>
                <dd class="col-sm-9">{{ number_format($expense->amount, 2) }}</dd>

                <dt class="col-sm-3">الوصف:</dt>
                <dd class="col-sm-9">{{ $expense->description }}</dd>

                <dt class="col-sm-3">تم الإنشاء بواسطة:</dt>
                <dd class="col-sm-9">{{ $expense->user->name ?? 'غير محدد' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
