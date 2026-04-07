@extends('layouts.panel')

@section('content')
<div class="container">
    <h2>تعديل {{ $type === 'reward' ? 'مكافأة' : 'جزاء' }}</h2>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                   <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('reward-penalty.update', ['type' => $type, 'id' => $item->id]) }}" method="POST">
        @csrf

        <div class="form-group mb-3">
            <label for="employee_id">الموظف</label>
            <input type="text" class="form-control" value="{{ $item->employee->name }}" disabled>
        </div>

        <div class="form-group mb-3">
            <label for="type">النوع</label>
            <select name="type" id="type" class="form-control" disabled>
                <option value="reward" {{ $type === 'reward' ? 'selected' : '' }}>مكافأة</option>
                <option value="penalty" {{ $type === 'penalty' ? 'selected' : '' }}>جزاء</option>
            </select>
        </div>

        <div class="form-group mb-3">
            <label for="amount">المبلغ</label>
            <input type="number" step="0.01" name="amount" id="amount" class="form-control" value="{{ $item->amount }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="date">التاريخ</label>
            <input type="date" name="date" id="date" class="form-control" value="{{ $item->date }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="reason">السبب</label>
            <textarea name="reason" id="reason" class="form-control">{{ $item->reason }}</textarea>
        </div>

        <button type="submit" class="btn btn-falcon-primary">تحديث</button>
        <a href="{{ route('reward-penalty.index') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
