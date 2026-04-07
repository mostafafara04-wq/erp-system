@extends('layouts.panel')

@section('content')
<div class="container">
    <h3 class="mb-4">المنتجات في المخزن {{ $warehouse->name }}</h3>

    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead >
                <tr>
                    <th>اسم المنتج</th>
                    <th>الكود</th>
                    <th>الكمية المتاحة</th>
                </tr>
            </thead>
            <tbody>
                @forelse($warehouse->warehouseProducts as $wp)
                    <tr>
                        <td>{{ $wp->product->name }}</td>
                        <td>{{ $wp->product->code }}</td>
                        <td>{{ $wp->quantity }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">لا توجد منتجات في هذا المخزن</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
