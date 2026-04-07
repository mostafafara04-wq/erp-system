@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h2 class="mb-3">إدارة العملاء</h2>

        <div class="d-flex justify-content-between mb-3 align-items-center">
            <!-- زر إضافة عميل جديد -->
            <a href="{{ route('customers.create') }}" class="btn btn-falcon-success btn-sm px-3"
                aria-label="إضافة عميل جديد">
                <span class="fas fa-plus" aria-hidden="true"></span>
                <span class="ms-1">إضافة عميل جديد</span>
            </a>
        </div>

        <div class="card shadow-lg">
            <div class="table-responsive">
                <table id="customersTable" class="table table-striped align-middle text-center  datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم العميل</th>
                            <th>الهاتف</th>
                            <th>البريد الإلكتروني</th>
                            <th>العنوان</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td>{{ $customer->id }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->phone ?? '-' }}</td>
                                <td>{{ $customer->email ?? '-' }}</td>
                                <td>{{ $customer->address ?? '-' }}</td>
                                <td class="text-end">
                                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                                        <a href="{{ route('customers.edit', $customer) }}"
                                            class="btn btn-sm btn-falcon-info">
                                            تعديل
                                        </a>

                                        <button class="btn btn-sm btn-falcon-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteCustomerModal{{ $customer->id }}">
                                            حذف
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteCustomerModal{{ $customer->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">تأكيد الحذف</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="إغلاق"></button>
                                        </div>
                                        <div class="modal-body">
                                            هل أنت متأكد أنك تريد حذف العميل؟
                                            <strong>{{ $customer->name }}</strong>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ route('customers.destroy', $customer) }}" method="POST">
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
@endsection

