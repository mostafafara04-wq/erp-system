@extends('layouts.panel')

@section('content')
<div class="container py-5">
    <h4 class="mb-3">إدارة الموردين</h4>

    <div class="d-flex justify-content-between mb-3">

        <a href="{{ route('suppliers.create') }}" class="btn btn-falcon-success btn-sm px-3">
            <span class="fas fa-plus"></span> إضافة مورد جديد
        </a>
    </div>

    <div class="card shadow-lg">
        <div class="table-responsive">
            <table id="suppliersTable" class="table table-striped align-middle  datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>الهاتف</th>
                        <th>الإيميل</th>
                        <th>العنوان</th>
                        <th class="text-end">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($suppliers as $supplier)
                        <tr>
                            <td>{{ $supplier->id }}</td>
                            <td>{{ $supplier->name }}</td>
                            <td>{{ $supplier->phone }}</td>
                            <td>{{ $supplier->email }}</td>
                            <td>{{ $supplier->address }}</td>
                            <td class="text-end">
                                <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-falcon-info">تعديل</a>
                                <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-falcon-danger">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $suppliers->links() }}
    </div>
</div>

@endsection
