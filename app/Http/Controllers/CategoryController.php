<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $categories = Category::when($search, function($q) use ($search){
            $q->where('nama','like',"%{$search}%")->orWhere('deskripsi','like',"%{$search}%");
        })->paginate(5)->withQueryString();
        return view('categories.index', compact('categories','search'));
    }
    public function create(){ return view('categories.create'); }
    public function store(Request $request)
    {
        $request->validate(['nama'=>'required|string|max:255','deskripsi'=>'nullable|string']);
        Category::create($request->only('nama','deskripsi'));
        return redirect()->route('categories.index')->with('success','Kategori berhasil dibuat!');
    }
    public function show(Category $category){ return view('categories.show', compact('category')); }
    public function edit(Category $category){ return view('categories.edit', compact('category')); }
    public function update(Request $request, Category $category)
    {
        $request->validate(['nama'=>'required|string|max:255','deskripsi'=>'nullable|string']);
        $category->update($request->only('nama','deskripsi'));
        return redirect()->route('categories.index')->with('success','Kategori berhasil diupdate!');
    }
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('categories.index')->with('success','Kategori berhasil dihapus!');
    }
}