@extends('layouts.panel')

@section('content')
    <div class="container py-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">تعديل بيانات الفرع</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('branches.update', $branch->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">اسم الفرع</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $branch->name }}"
                            placeholder="اكتب اسم الفرع" required>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">الموقع</label>
                        <input type="text" name="location" id="location" class="form-control"
                            value="{{ $branch->location }}" placeholder="اكتب موقع الفرع">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">رقم الهاتف</label>
                        <input type="text" name="phone" id="phone" class="form-control"
                            value="{{ $branch->phone }}" placeholder="اكتب رقم الهاتف" pattern="[0-9]+" title="أرقام فقط">
                    </div>

                    <div class="mb-3">
                        <label for="open_time" class="form-label">موعد الفتح</label>
                        <input type="time" name="open_time" id="open_time" class="form-control"
                            value="{{ $branch->open_time }}">
                    </div>

                    <div class="mb-3">
                        <label for="close_time" class="form-label">موعد الغلق</label>
                        <input type="time" name="close_time" id="close_time" class="form-control"
                            value="{{ $branch->close_time }}">
                    </div>

                    <div class="mb-3">
                        <label for="active" class="form-label">حالة الفرع</label>
                        <select name="active" id="active" class="form-select">
                            <option value="on" {{ $branch->active === 'on' ? 'selected' : '' }}>✅ في الخدمة</option>
                            <option value="off" {{ $branch->active === 'off' ? 'selected' : '' }}>❌ خارج الخدمة</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-falcon-primary">
                        <span class="fas fa-edit"></span> تحديث
                    </button>
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary">رجوع</a>
                </form>
            </div>
        </div>
    </div>
@endsection
