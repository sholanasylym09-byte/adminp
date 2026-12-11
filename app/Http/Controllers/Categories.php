<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryForm;
use App\Models\Advert;
use App\Models\Category;
use Illuminate\Support\Str;

class Categories
{
    public function index()
    {
        $roots = Category::whereNull('parent_id')->orderBy('name')->get();
        $total = Advert::selectRaw('count(*)')
            ->where(function ($query) {
                $query->whereColumn('category_id', 'categories.id')
                    ->orWhereIn('category_id', function ($children) {
                        $children->from('categories as child')->select('child.id')
                            ->whereColumn('child.parent_id', 'categories.id');
                    });
            });
        $tree = Category::leftJoin('categories as root', 'root.id', 'categories.parent_id')
            ->select('categories.*', 'root.name as root_name')
            ->addSelect(['adverts_count' => $total, 'live' => (clone $total)->published()])
            ->orderByRaw('coalesce(root.name,categories.name), coalesce(categories.parent_id,categories.id), categories.family, categories.name')
            ->paginate(20)->withQueryString();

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
