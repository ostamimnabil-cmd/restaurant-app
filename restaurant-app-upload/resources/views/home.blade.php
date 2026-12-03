@extends('layouts.app')

@section('content')
<header class="site-header">
    <div class="wrap">
        <a class="logo" href="{{ route('home') }}">مطعم الديوان</a>
        <nav>
            <a href="#menu">القائمة</a>
            <a href="#book">احجز طاولة</a>
        </nav>
    </div>
</header>

<div class="hero">
    <div class="wrap">
        <h1>مائدة عربية تجمع العائلة</h1>
        <p>أطباق مطبوخة على الطريقة التقليدية، بمكونات طازجة تصل كل صباح.</p>
        <a class="btn" href="#book">احجز طاولتك</a>
    </div>
</div>

<section class="block" id="menu">
    <div class="wrap">
        <h2 class="title">قائمة الطعام</h2>

        @forelse ($categories as $category)
            <h3 class="cat-title">{{ $category->name }}</h3>
            <div class="grid">
                @foreach ($category->dishes as $dish)
                    <article class="card">
                        <div class="pic">
                            @if ($dish->image_url)
                                <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}" loading="lazy">
                            @else
                                بدون صورة
                            @endif
                        </div>
                        <div class="body">
                            <div class="row"><span>{{ $dish->name }}</span><span class="price">{{ number_format($dish->price, 2) }} ر.س</span></div>
                            <p class="muted" style="margin:0">{{ $dish->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @empty
            <p class="muted">لا توجد أطباق في القائمة بعد. أضفها من لوحة التحكم.</p>
        @endforelse
    </div>
</section>

<section class="block" id="book" style="padding-top:0">
    <div class="wrap">
        <h2 class="title" style="margin-bottom:16px">احجز طاولة</h2>

        @if (session('success'))
            <div class="alert ok" role="status">{{ session('success') }}</div>
        @endif

        <form class="form" method="POST" action="{{ route('reserve') }}">
            @csrf
            <label>الاسم
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name')<span class="err">{{ $message }}</span>@enderror
            </label>
            <label>رقم الجوال
                <input type="tel" name="phone" value="{{ old('phone') }}" required>
                @error('phone')<span class="err">{{ $message }}</span>@enderror
            </label>
            <label>التاريخ
                <input type="date" name="date" value="{{ old('date') }}" min="{{ date('Y-m-d') }}" required>
                @error('date')<span class="err">{{ $message }}</span>@enderror
            </label>
            <label>الوقت
                <select name="time" required>
                    @foreach (['6:00 م', '7:00 م', '8:00 م', '9:00 م', '10:00 م'] as $t)
                        <option @selected(old('time') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </label>
            <label>عدد الأشخاص
                <input type="number" name="guests" min="1" max="20" value="{{ old('guests', 2) }}" required>
                @error('guests')<span class="err">{{ $message }}</span>@enderror
            </label>
            <label class="full">ملاحظات (اختياري)
                <textarea name="notes" rows="2">{{ old('notes') }}</textarea>
            </label>
            <div class="full"><button class="btn" type="submit">أرسل طلب الحجز</button></div>
        </form>
    </div>
</section>

<footer class="site"><div class="wrap">مطعم الديوان © {{ date('Y') }}</div></footer>
@endsection
