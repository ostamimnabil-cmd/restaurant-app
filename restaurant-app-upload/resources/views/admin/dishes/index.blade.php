@extends('admin.layout')

@section('admin')
<h1>الأطباق <a class="btn sm" href="{{ route('admin.dishes.create') }}">إضافة طبق</a></h1>

<div class="table-wrap">
<table>
    <thead><tr><th>الصورة</th><th>الاسم</th><th>القسم</th><th>السعر</th><th>الحالة</th><th></th></tr></thead>
    <tbody>
    @forelse ($dishes as $dish)
        <tr>
            <td>@if ($dish->image_url)<img class="thumb" src="{{ $dish->image_url }}" alt="">@else<span class="thumb"></span>@endif</td>
            <td>{{ $dish->name }}</td>
            <td>{{ $dish->category->name }}</td>
            <td>{{ number_format($dish->price, 2) }}</td>
            <td><span class="badge {{ $dish->is_available ? 'on' : 'off' }}">{{ $dish->is_available ? 'متوفر' : 'غير متوفر' }}</span></td>
            <td class="actions">
                <a class="btn alt sm" href="{{ route('admin.dishes.edit', $dish) }}">تعديل</a>
                <form method="POST" action="{{ route('admin.dishes.destroy', $dish) }}" onsubmit="return confirm('حذف هذا الطبق؟')">
                    @csrf @method('DELETE')
                    <button class="btn danger sm">حذف</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="muted">لا توجد أطباق. ابدأ بإضافة أول طبق.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="pager">{{ $dishes->links('pagination::default') }}</div>
@endsection
