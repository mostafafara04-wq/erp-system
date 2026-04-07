@extends('layouts.panel')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                <div class="card shadow-sm mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">سجلات المكافآت والجزاءات</h3>
                        <a href="{{ route('reward-penalty.create') }}" class="btn btn-falcon-success">
                            <i class="fas fa-plus"></i> إضافة مكافأة / جزاء
                        </a>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle  datatable">
                                <thead>
                                    <tr>
                                        <th>الموظف</th>
                                        <th>النوع</th>
                                        <th>المبلغ</th>
                                        <th>التاريخ</th>
                                        <th>السبب</th>
                                        <th class="text-center">إجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rewards as $reward)
                                        <tr>
                                            <td>{{ $reward->employee->name }}</td>
                                            <td><span class="badge bg-success">مكافأة</span></td>
                                            <td>{{ number_format($reward->amount, 2) }}</td>
                                            <td>{{ $reward->date }}</td>
                                            <td>{{ $reward->reason }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('reward-penalty.edit', ['type' => 'reward', 'id' => $reward->id]) }}"
                                                    class="btn btn-sm btn-falcon-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form
                                                    action="{{ route('reward-penalty.destroy', ['type' => 'reward', 'id' => $reward->id]) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-falcon-danger">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach

                                    @foreach ($penalties as $penalty)
                                        <tr>
                                            <td>{{ $penalty->employee->name }}</td>
                                            <td><span class="badge bg-danger">جزاء</span></td>
                                            <td>{{ number_format($penalty->amount, 2) }}</td>
                                            <td>{{ $penalty->date }}</td>
                                            <td>{{ $penalty->reason }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('reward-penalty.edit', ['type' => 'penalty', 'id' => $penalty->id]) }}"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form
                                                    action="{{ route('reward-penalty.destroy', ['type' => 'penalty', 'id' => $penalty->id]) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div><!-- table-responsive -->
                    </div><!-- card-body -->
                </div><!-- card -->

            </div>
        </div>
    </div>
@endsection
