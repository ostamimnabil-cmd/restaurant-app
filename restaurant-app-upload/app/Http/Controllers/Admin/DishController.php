<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DishController extends Controller
{
    public function index()
    {
        $dishes = Dish::with('category')->latest()->paginate(15);

        return view('admin.dishes.index', compact('dishes'));
    }

    public function create()
    {
        return view('admin.dishes.form', [
            'dish' => new Dish(['is_available' => true]),
            'categories' => Category::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }

        Dish::create($data);

        return redirect()->route('admin.dishes.index')->with('success', 'تمت إضافة الطبق.');
    }

    public function edit(Dish $dish)
    {
        return view('admin.dishes.form', ['dish' => $dish, 'categories' => Category::all()]);
    }

    public function update(Request $request, Dish $dish)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($dish->image) {
                Storage::disk('public')->delete($dish->image);
            }
            $data['image'] = $request->file('image')->store('dishes', 'public');
        }

        $dish->update($data);

        return redirect()->route('admin.dishes.index')->with('success', 'تم حفظ التعديلات.');
    }

    public function destroy(Dish $dish)
    {
        if ($dish->image) {
            Storage::disk('public')->delete($dish->image);
        }
        $dish->delete();

        return back()->with('success', 'تم حذف الطبق.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:120',
            'description' => 'nullable|string|max:500',
            'price'       => 'required|numeric|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);
        $data['is_available'] = $request->boolean('is_available');

        return $data;
    }
}
