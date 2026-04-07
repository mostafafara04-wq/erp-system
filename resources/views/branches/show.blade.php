@extends('layouts.panel')

@section('content')
    <div class="container">
        <h3 class="mb-4">المنتجات في فرع {{ $branch->name }}</h3>

        <div class="table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead>
                    <tr>
                        <th>اسم المنتج</th>
                        <th>الكود</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branch->products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->code }}</td>
                            <td>
                                {{ $product->price ?? 'لم يتم تحديد سعر لهذا المنتج' }}
                            </td>
                            <td>
                                @if (!is_null($product->quantity) && $product->quantity > 0)
                                    {{ $product->quantity }}
                                @else
                                    لم يتم سحب أي كمية من هذا المنتج
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">لا توجد منتجات في هذا الفرع</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
