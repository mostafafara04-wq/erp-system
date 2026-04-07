@extends('layouts.panel')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">المصاريف</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('expenses.create') }}" class="btn btn-falcon-success btn-sm">
                        <i class="fas fa-plus"></i> إضافة مصروف
                    </a>
                    <a href="{{ route('expense-categories.index') }}" class="btn btn-falcon-warning btn-sm">
                        <i class="fas fa-list"></i> التصنيفات
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0  datatable">
                        <thead class="bg-light">
                            <tr>
                                <th>التاريخ</th>
                                <th>التصنيف</th>
                                <th>المبلغ</th>
                                <th>الوصف</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($expenses as $expense)
                                <tr>
                                    <td>{{ $expense->date }}</td>
                                    <td>{{ $expense->category->name }}</td>
                                    <td>{{ number_format($expense->amount, 2) }}</td>
                                    <td>{{ $expense->description }}</td>
                                    <td>
                                        <a href="{{ route('expenses.edit', $expense->id) }}" class="btn btn-sm btn-falcon-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ route('expenses.show', $expense->id) }}" class="btn btn-sm btn-falcon-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-falcon-danger"
                                                onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 px-3">
                    {{ $expenses->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
