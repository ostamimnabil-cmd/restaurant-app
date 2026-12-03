<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Reservation;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::with(['dishes' => fn ($q) => $q->where('is_available', true)->orderBy('name')])
            ->get()
            ->filter(fn ($c) => $c->dishes->isNotEmpty());

        return view('home', compact('categories'));
    }

    public function reserve(Request $request)
    {
        $data = $request->validate([
            'name'   => 'required|string|max:100',
            'phone'  => 'required|string|max:30',
            'date'   => 'required|date|after_or_equal:today',
            'time'   => 'required|string|max:20',
            'guests' => 'required|integer|min:1|max:20',
            'notes'  => 'nullable|string|max:500',
        ], [
            'date.after_or_equal' => 'اختر تاريخاً من اليوم فصاعداً.',
        ]);

        Reservation::create($data);

        return redirect(route('home') . '#book')
            ->with('success', 'وصلنا طلب حجزك. سنتصل بك على رقم الجوال لتأكيده.');
    }
}
