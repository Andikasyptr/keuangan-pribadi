<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = $request->user()->categories()->withCount('transactions')->orderBy('name')->get();
        return view('categories.index', [
            'income' => $categories->where('type', 'income'),
            'expenseByBucket' => $categories->where('type', 'expense')->groupBy('bucket'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('categories')->where('user_id', $request->user()->id)->where('type', $request->type)],
            'type' => 'required|in:income,expense',
            'bucket' => 'required_if:type,expense|nullable|in:needs,wants,savings,debt',
            'color' => 'required|regex:/^#[0-9a-fA-F]{6}$/',
        ]);
        if ($data['type'] === 'income') $data['bucket'] = null;

        $request->user()->categories()->create($data);
        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function destroy(Request $request, Category $category)
    {
        abort_unless($category->user_id === $request->user()->id, 403);
        if ($category->transactions()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih dipakai transaksi, tidak bisa dihapus.']);
        }
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }
}