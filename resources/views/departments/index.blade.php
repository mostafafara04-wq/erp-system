@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h4 class="mb-3">إدارة الأقسام</h4>

        <div class="d-flex justify-content-between mb-3">


            <button class="btn btn-falcon-success btn-sm px-3" type="button" data-bs-toggle="modal"
                data-bs-target="#createDepartmentModal" aria-label="إضافة قسم جديد">
                <span class="fas fa-plus" data-fa-transform="shrink-3 down-2"></span>
                <span class="ms-1">إضافة قسم جديد</span>
            </button>
        </div>

        <div class="card shadow-lg">
            <div class="table-responsive">
                <table id="departmentsTable" class="table table-striped align-middle datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم القسم</th>
                            <th>المخزن التابع له</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($departments as $department)
                            <tr>
                                <td>{{ $department->id }}</td>
                                <td>{{ $department->name }}</td>
                                <td>{{ $department->warehouse ? $department->warehouse->name : '-' }}</td>
                                <td class="text-end">
                                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                                        <!-- زرار تعديل -->
                                        <button class="btn btn-sm btn-falcon-info" data-bs-toggle="modal"
                                            data-bs-target="#editDepartmentModal{{ $department->id }}">
                                            تعديل
                                        </button>

                                        <!-- زرار حذف -->
                                        <button class="btn btn-sm btn-falcon-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteDepartmentModal{{ $department->id }}">
                                            حذف
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editDepartmentModal{{ $department->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('departments.update', $department) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">تعديل القسم</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">اسم القسم</label>
                                                    <input type="text" name="name" class="form-control"
                                                        value="{{ $department->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">المخزن التابع له</label>
                                                    <select name="warehouse_id" class="form-select" required>
                                                        @foreach ($warehouses as $warehouse)
                                                            <option value="{{ $warehouse->id }}"
                                                                {{ $department->warehouse_id == $warehouse->id ? 'selected' : '' }}>
                                                                {{ $warehouse->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-falcon-primary">حفظ</button>
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">إلغاء</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteDepartmentModal{{ $department->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">تأكيد الحذف</h5>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            هل أنت متأكد أنك تريد حذف هذا القسم؟
                                            <strong>{{ $department->name }}</strong>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ route('departments.destroy', $department->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
                                            </form>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">إلغاء</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- روابط الـ Pagination -->
        <div class="mt-3">
            {{ $departments->links() }}
        </div>
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createDepartmentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('departments.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">إضافة قسم جديد</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">اسم القسم</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">المخزن التابع له</label>
                            <select name="warehouse_id" class="form-select" required>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-falcon-primary">حفظ</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
