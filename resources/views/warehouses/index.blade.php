@extends('layouts.panel')


@section('content')
    <div class="container py-5">
        <h4 class="mb-3">إدارة المخازن</h4>

        <div class="d-flex justify-content-between mb-3">
            <!-- مربع البحث -->


            <!-- زرارين جنب بعض -->
            <div class="d-flex">
                <!-- زر إضافة مخزن جديد -->
                <button class="btn btn-falcon-success btn-sm px-3 me-2" type="button" data-bs-toggle="modal"
                    data-bs-target="#createWarehouseModal" aria-label="إضافة مخزن جديد">
                    <span class="fas fa-plus" data-fa-transform="shrink-3 down-2"></span>
                    <span class="ms-1">إضافة مخزن جديد</span>
                </button>

                <a href="{{ route('stock_transfers.index') }}" class="btn btn-falcon-info btn-sm px-3"
                    aria-label="سجل التحويلات">
                    <span class="fas fa-exchange-alt" data-fa-transform="shrink-3 down-2"></span>
                    <span class="ms-1">سجل التحويلات</span>
                </a>
            </div>
        </div>

        <div class="card shadow-lg">
            <div class="table-responsive">
                <table id="warehousesTable" class="table table-striped align-middle  datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المخزن</th>
                            <th>الموقع</th>
                            <th>الحالة</th>
                            <th>الفرع التابع له</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($warehouses as $warehouse)
                            <tr>
                                <td>{{ $warehouse->id }}</td>
                                <td>{{ $warehouse->name }}</td>
                                <td>{{ $warehouse->location ?? '-' }}</td>
                                <td>
                                    @if ($warehouse->active === 'on')
                                        <span class="badge rounded-pill badge-soft-success">
                                            <i class="fas fa-check-circle me-1"></i> المخزن في الخدمة
                                        </span>
                                    @else
                                        <span class="badge rounded-pill badge-soft-danger">
                                            <i class="fas fa-times-circle me-1"></i> المخزن خارج الخدمة
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{ $warehouse->branch ? $warehouse->branch->name : '-' }}
                                </td>
                                <td class="text-end">
                                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                                        <!-- زرار تعديل -->
                                        <button class="btn btn-sm btn-falcon-info" data-bs-toggle="modal"
                                            data-bs-target="#editWarehouseModal{{ $warehouse->id }}">
                                            تعديل
                                        </button>

                                        <!-- زرار حذف -->
                                        <button class="btn btn-sm btn-falcon-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteWarehouseModal{{ $warehouse->id }}">
                                            حذف
                                        </button>

                                        <a href="{{ route('warehouses.show', $warehouse->id) }}"
                                            class="btn btn-sm btn-falcon-primary">
                                            عرض
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editWarehouseModal{{ $warehouse->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('warehouses.update', $warehouse) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title">تعديل المخزن</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">اسم المخزن</label>
                                                    <input type="text" name="name" class="form-control"
                                                        value="{{ $warehouse->name }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">الموقع</label>
                                                    <input type="text" name="location" class="form-control"
                                                        value="{{ $warehouse->location }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">الفرع التابع له</label>
                                                    <select name="branch_id" class="form-select" required>
                                                        @foreach ($branches as $branch)
                                                            <option value="{{ $branch->id }}"
                                                                {{ $warehouse->branch_id == $branch->id ? 'selected' : '' }}>
                                                                {{ $branch->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-check">
                                                    <input type="hidden" name="active" value="off">
                                                    <input type="checkbox" name="active" class="form-check-input"
                                                        id="active{{ $warehouse->id }}" value="on"
                                                        {{ $warehouse->active === 'on' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="active{{ $warehouse->id }}">
                                                        المخزن في الخدمة
                                                    </label>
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
                            <div class="modal fade" id="deleteWarehouseModal{{ $warehouse->id }}" tabindex="-1"
                                aria-labelledby="deleteWarehouseLabel{{ $warehouse->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="deleteWarehouseLabel{{ $warehouse->id }}">
                                                تأكيد الحذف
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white"
                                                data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            هل أنت متأكد أنك تريد حذف هذا المخزن؟
                                            <strong>{{ $warehouse->name }}</strong>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ route('warehouses.destroy', $warehouse->id) }}"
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
    </div>

    <!-- Create Modal -->
    <div class="modal fade" id="createWarehouseModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('warehouses.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">إضافة مخزن جديد</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">اسم المخزن</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الموقع</label>
                            <input type="text" name="location" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الفرع التابع له</label>
                            <select name="branch_id" class="form-select" required>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-check">
                            <input type="hidden" name="active" value="off">
                            <input type="checkbox" name="active" class="form-check-input" id="activeCreate"
                                value="on" checked>
                            <label class="form-check-label" for="activeCreate">المخزن في الخدمة</label>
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
