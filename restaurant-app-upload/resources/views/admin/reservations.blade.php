@extends('admin.layout')

@section('admin')
<h1>الحجوزات</h1>

@php $labels = ['pending' => 'قيد الانتظار', 'confirmed' => 'مؤكد', 'cancelled' => 'ملغي']; @endphp

<div class="table-wrap">
<table>
    <thead><tr><th>الاسم</th><th>الجوال</th><th>التاريخ</th><th>الوقت</th><th>الأشخاص</th><th>الحالة</th><th></th></tr></thead>
    <tbody>
    @forelse ($reservations as $r)
        <tr>
            <td>{{ $r->name }}@if ($r->notes)<div class="muted">{{ $r->notes }}</div>@endif</td>
            <td dir="ltr" style="text-align:right">{{ $r->phone }}</td>
            <td>{{ $r->date->format('Y-m-d') }}</td>
            <td>{{ $r->time }}</td>
            <td>{{ $r->guests }}</td>
            <td><span class="badge {{ $r->status }}">{{ $labels[$r->status] }}</span></td>
            <td class="actions">
                <form method="POST" action="{{ route('admin.reservations.update', $r) }}">
                    @csrf @method('PATCH')
                    <select name="status" onchange="this.form.submit()" aria-label="تغيير الحالة">
                        @foreach ($labels as $k => $v)<option value="{{ $k }}" @selected($r->status === $k)>{{ $v }}</option>@endforeach
                    </select>
                </form>
                <form method="POST" action="{{ route('admin.reservations.destroy', $r) }}" onsubmit="return confirm('حذف هذا الحجز؟')">
                    @csrf @method('DELETE')
                    <button class="btn danger sm">حذف</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="muted">لا توجد حجوزات بعد.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="pager">{{ $reservations->links('pagination::default') }}</div>
@endsection
