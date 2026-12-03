@extends('admin.layout')

@section('admin')
<h1>{{ $dish->exists ? 'تعديل الطبق' : 'إضافة طبق' }}</h1>

<form class="form" method="POST" enctype="multipart/form-data"
      action="{{ $dish->exists ? route('admin.dishes.update', $dish) : route('admin.dishes.store') }}">
    @csrf
    @if ($dish->exists) @method('PUT') @endif

    <label>الاسم
        <input type="text" name="name" value="{{ old('name', $dish->name) }}" required>
        @error('name')<span class="err">{{ $message }}</span>@enderror
    </label>
    <label>القسم
        <select name="category_id" required>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $dish->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id')<span class="err">{{ $message }}</span>@enderror
    </label>
    <label>السعر (ر.س)
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $dish->price) }}" required>
        @error('price')<span class="err">{{ $message }}</span>@enderror
    </label>
    <label>الصورة
        <input type="file" name="image" accept="image/*">
        @error('image')<span class="err">{{ $message }}</span>@enderror
        @if ($dish->image_url)<img class="thumb" src="{{ $dish->image_url }}" alt="">@endif
    </label>
    <label class="full">الوصف
        <textarea name="description" rows="3">{{ old('description', $dish->description) }}</textarea>
    </label>
    <label class="check full">
        <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $dish->is_available))> متوفر في القائمة
    </label>
    <div class="full actions">
        <button class="btn" type="submit">حفظ</button>
        <a class="btn alt" href="{{ route('admin.dishes.index') }}">إلغاء</a>
    </div>
</form>
@endsection
