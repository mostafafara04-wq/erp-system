@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h2 class="mb-3">إدارة المنتجات</h2>

        <div class="d-flex justify-content-between mb-3 align-items-center">

            <a href="{{ route('products.create') }}" class="btn btn-falcon-success btn-sm px-3"
                aria-label="إضافة منتج جديد">
                <span class="fas fa-plus" aria-hidden="true"></span>
                <span class="ms-1">إضافة منتج جديد</span>
            </a>
        </div>

        <div class="card shadow-lg">
            <div class="table-responsive">
                <table id="productsTable" class="table table-striped align-middle datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم المنتج</th>
                            <th>الكود</th>
                            <th>السعر</th>
                            <th>القسم</th>
                            <th>المخزن</th>
                            <th>الكمية</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->code }}</td>
                                <td>{{ $product->price }}</td>
                                <td>{{ $product->department ? $product->department->name : '-' }}</td>
                                <td>{{ $product->department && $product->department->warehouse ? $product->department->warehouse->name : '-' }}
                                </td>
                                <td>{{ $product->quantity }}</td>
                                <td class="text-end">
                                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                                        <a href="{{ route('product.details.edit', $product) }}"
                                            class="btn btn-sm btn-falcon-primary"
                                            aria-label="إضافة تفاصيل المنتج {{ $product->name }}">
                                            إضافة تفاصيل المنتج
                                        </a>

                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-falcon-info"
                                            aria-label="تعديل المنتج {{ $product->name }}">
                                            تعديل
                                        </a>

                                        <button class="btn btn-sm btn-falcon-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteProductModal{{ $product->id }}"
                                            aria-label="حذف المنتج {{ $product->name }}">
                                            حذف
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="deleteProductModal{{ $product->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">تأكيد الحذف</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="إغلاق"></button>
                                        </div>
                                        <div class="modal-body">
                                            هل أنت متأكد أنك تريد حذف المنتج؟
                                            <strong>{{ $product->name }}</strong>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ route('products.destroy', $product) }}" method="POST">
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
