@extends('layouts.panel')

@section('content')
    <div class="container py-5">
        <h2 class="mb-3">فواتير البيع</h2>

        <div class="d-flex justify-content-between mb-3 align-items-center">
            <!-- مربع البحث -->


            <a href="{{ route('sales-invoices.create') }}" class="btn btn-falcon-success btn-sm px-3"
                aria-label="إضافة فاتورة جديدة">
                <span class="fas fa-plus" aria-hidden="true"></span>
                <span class="ms-1">إضافة فاتورة جديدة</span>
            </a>
        </div>

        <div class="card shadow-lg">
            <div class="table-responsive">
                <table id="invoicesTable" class="table table-striped align-middle  datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>العميل</th>
                            <th>قام بانشاء الفاتوره</th>
                            <th>تاريخ الفاتورة</th>
                            <th>الإجمالي</th>
                            <th class="text-end">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoices as $invoice)
                            <tr>
                                <td>{{ $invoice->id }}</td>
                                <td>{{ $invoice->customer->name }}</td>
                                <td>{{ $invoice->user->name }}</td>
                                <td>{{ $invoice->invoice_date }}</td>
                                <td>{{ $invoice->total }}</td>
                                <td class="text-end">
                                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                                        <!-- زرار عرض -->
                                        <a href="{{ route('sales-invoices.show', $invoice) }}"
                                            class="btn btn-sm btn-falcon-info">
                                            عرض
                                        </a>

                                        <!-- زرار حذف -->
                                        <button class="btn btn-sm btn-falcon-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteInvoiceModal{{ $invoice->id }}">
                                            حذف
                                        </button>

                                        <!-- زرار طباعة PDF -->
                                        <a href="{{ route('sales-invoices.print', $invoice->id) }}" target="_blank"
                                            class="btn btn-sm btn-falcon-primary">
                                            <span class="fas fa-file-pdf"></span> طباعة
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteInvoiceModal{{ $invoice->id }}" tabindex="-1"
                                aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title">تأكيد الحذف</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                                aria-label="إغلاق"></button>
                                        </div>
                                        <div class="modal-body">
                                            هل أنت متأكد أنك تريد حذف الفاتورة رقم <strong>{{ $invoice->id }}</strong>؟
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ route('sales-invoices.destroy', $invoice) }}" method="POST">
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
