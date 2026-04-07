@extends('layouts.panel')

@section('content')
    <div class="container py-4">
        <h4 class="mb-5">إدارة الفروع</h4>

        <div class="d-flex justify-content-between mb-3">


            <button class="btn btn-falcon-success btn-sm px-3" type="button" data-bs-toggle="modal"
                data-bs-target="#createWarehouseModal" aria-label="إضافة مخزن جديد">
                <span class="fas fa-plus" data-fa-transform="shrink-3 down-2"></span>
                <span class="ms-1">إضافة مخزن جديد</span>
            </button>
        </div>


        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="branchesTable" class="table table-striped align-middle mb-0  datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم الفرع</th>
                                <th>الموقع</th>
                                <th>الهاتف</th>
                                <th>الحالة</th>
                                <th>يفتح</th>
                                <th>يغلق</th>
                                <th class="text-end">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($branches as $branch)
                                <tr>
                                    <td>{{ $branch->id }}</td>
                                    <td>{{ $branch->name }}</td>
                                    <td>{{ $branch->location ?? '-' }}</td>
                                    <td>{{ $branch->phone ?? '-' }}</td>
                                    <td>
                                        @if ($branch->active === 'on')
                                            <span class="badge rounded-pill badge-soft-success">
                                                <span class="fas fa-check-circle me-1"></span> في الخدمة
                                            </span>
                                        @else
                                            <span class="badge rounded-pill badge-soft-danger">
                                                <span class="fas fa-times-circle me-1"></span> خارج الخدمة
                                            </span>
                                        @endif

                                    </td>
                                    <td>{{ $branch->open_time ? \Carbon\Carbon::parse($branch->open_time)->format('H:i') : '-' }}
                                    </td>
                                    <td>{{ $branch->close_time ? \Carbon\Carbon::parse($branch->close_time)->format('H:i') : '-' }}
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex flex-wrap gap-2 justify-content-end">
                                            <!-- زرار تعديل -->
                                            <a href="{{ route('branches.edit', $branch->id) }}"
                                                class="btn btn-sm btn-falcon-primary">
                                                <span class="fas fa-edit"></span> تعديل
                                            </a>

                                            <!-- زرار حذف -->
                                            <button class="btn btn-sm btn-falcon-danger" data-bs-toggle="modal"
                                                data-bs-target="#deleteBranchModal{{ $branch->id }}">
                                                <span class="fas fa-trash"></span> حذف
                                            </button>

                                            <a href="{{ route('branches.show', $branch->id) }}"
                                                class="btn btn-sm btn-falcon-info">
                                                <span class="fas fa-box-open"></span> عرض المنتجات
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <!-- مودال الحذف -->
                                <div class="modal fade" id="deleteBranchModal{{ $branch->id }}" tabindex="-1"
                                    aria-labelledby="deleteBranchLabel{{ $branch->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title" id="deleteBranchLabel{{ $branch->id }}">تأكيد
                                                    الحذف</h5>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="إغلاق"></button>
                                            </div>
                                            <div class="modal-body">
                                                هل أنت متأكد أنك تريد حذف الفرع <strong>{{ $branch->name }}</strong>؟
                                            </div>
                                            <div class="modal-footer">
                                                <form action="{{ route('branches.destroy', $branch->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">إلغاء</button>
                                                    <button type="submit" class="btn btn-danger">
                                                        <span class="fas fa-trash"></span> نعم، احذف
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty

                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>

@endsection
