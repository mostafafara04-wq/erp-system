@extends('layouts.panel')

@section('content')
    <div class="container">
        <h3 class="mt-5">إضافة تفاصيل المنتج: {{ $product->name }}</h3>

        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">الكمية</label>
                <input type="number" name="quantity" class="form-control" min="0" value="{{ $product->quantity }}">
            </div>

            <div class="mb-3">
                <label class="form-label">السعر</label>
                <input type="number" step="0.01" name="price" id="priceInput" class="form-control"
                    value="{{ $product->price }}">
                <small id="profitText" class="d-block mt-1 text-success"></small>
            </div>

            <input type="hidden" name="name" value="{{ $product->name }}">
            <input type="hidden" name="code" value="{{ $product->code }}">
            <input type="hidden" name="department_id" value="{{ $product->department_id }}">

            <button type="submit" class="btn btn-falcon-primary">حفظ</button>
        </form>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let priceInput = document.getElementById("priceInput");
            let profitText = document.getElementById("profitText");

            // آخر سعر شراء جاي من الكنترولر
            let lastPurchasePrice = @json($lastPurchasePrice);

            priceInput.addEventListener("input", function() {
                let sellingPrice = parseFloat(this.value);
                if (!isNaN(sellingPrice)) {
                    if (sellingPrice <= lastPurchasePrice) {
                        profitText.textContent = "⚠️ السعر لازم يكون أكبر من آخر سعر شراء (" +
                            lastPurchasePrice + ")";
                        profitText.classList.remove("text-success");
                        profitText.classList.add("text-danger");
                    } else {
                        let profit = sellingPrice - lastPurchasePrice;
                        profitText.textContent = "مكسبك في الوحدة: " + profit.toFixed(2) + " جنيه";
                        profitText.classList.remove("text-danger");
                        profitText.classList.add("text-success");
                    }
                } else {
                    profitText.textContent = "";
                }
            });
        });
    </script>
@endsection
