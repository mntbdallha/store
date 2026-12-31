@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">طلبات الخدمات</h3>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-dark table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم الزبون</th>
                    <th>البريد الإلكتروني</th>
                    <th>الهاتف</th>
                    <th>نوع الخدمة</th>
                    <th>المنتج المرتبط</th>
                    <th>ملاحظات</th>
                    <th>الحالة</th>
                    <th>الأحداث</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->customer_name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->phone ?? '—' }}</td>
                        <td>{{ $item->service_type }}</td>
                        <td>{{ $item->product?->name ?? '—' }}</td>
                        <td>{{ $item->notes ?? '—' }}</td>
                        <td>
                            <form action="{{ route('admin.service_requests.status', $item) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="pending" @selected($item->status === 'pending')>قيد الانتظار</option>
                                    <option value="in_progress" @selected($item->status === 'in_progress')>قيد التنفيذ</option>
                                    <option value="completed" @selected($item->status === 'completed')>مكتمل</option>
                                    <option value="cancelled" @selected($item->status === 'cancelled')>ملغي</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <form action="{{ route('admin.service_requests.destroy', $item) }}" method="POST"
                                onsubmit="return confirm('هل أنتِ متأكدة من حذف الطلب؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">لا توجد طلبات خدمات حتى الآن.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $requests->links() }}
    </div>
</div>
@endsection