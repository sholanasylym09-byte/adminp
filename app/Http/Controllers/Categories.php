<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryForm;
use App\Models\Category;
use Illuminate\Support\Str;

class Categories
{
    public function index()
    {
        $roots = Category::whereNull('parent_id')->orderBy('name')->get();
        $counts = ['adverts', 'adverts as live' => fn ($q) => $q->published()];
        $tree = Category::withCount($counts)->with(['children' => fn ($q) => $q->withCount($counts)->orderBy('name')])->whereNull('parent_id')->orderBy('name')->paginate(20)->withQueryString();

        return view('categories', compact('roots', 'tree'));
    }

    public function save(CategoryForm $request, ?Category $category = null)
    {
        $category ??= new Category;
        $category->fill($request->validated());
        if (! $category->exists) {
            $base = Str::slug($category->name) ?: 'category';
            $category->slug = $base;
            for ($i = 2; Category::whereSlug($category->slug)->exists(); $i++) {
                $category->slug = $base.'-'.$i;
            }
        }
        $category->save();

        return back()->with('ok', 'Категория сохранена');
    }

    public function remove(Category $category)
    {
        foreach (['children' => 'подкатегорий', 'adverts' => 'объявлений'] as $relation => $label) {
            if ($n = $category->$relation()->count()) {
                return back()->withErrors("Нельзя удалить. Привязано $label — $n");
            }
        }
        $category->delete();

        return back()->with('ok', 'Категория удалена');
    }
}
