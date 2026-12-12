<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\CategoryFilterRequest;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(CategoryFilterRequest $request) :View 
    {
        Gate::authorize('viewAny',Category::class);
        $filters = $request->filters();  
        $user = $request->user();
        $query = Category::query();
        if (!$user?->hasRole('admin')) {
            $query->active();
        }
        $query->when($filters['status'] === '0', function ($query) {
            $query->inactive();
        })->when($filters['status'] === '1', function ($query) {
            $query->active();
        })->when($filters['search'], function ($query, $search){
            $query->search($search);
        });
        $categories = $query->orderBy('id', 'desc')
        ->paginate(10)
        ->appends([
            'status' => $filters['status'],
            'search' => $filters['search']
        ]);
        return view('category.index', [
            'categories' => $categories,
            'current_status' => $filters['status'],
            'current_search' => $filters['search']
        ]);
    }
           
 

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $validated = $request->validated(); 
        Gate::authorize('create',Category::class);
        if($request->hasFile('image'))
        {
            $imagePath = $request->file('image')->store('categories/images','public');
        }else{
            $imagePath = 'images/default-category.png';
        }
        $validated['slug'] = Str::slug($validated['name']);
        $validated['image'] = $imagePath;
        Category::create($validated);
        return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        Gate::authorize('view',$category);
        return view('category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        Gate::authorize('update', $category);

        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            $oldImage = $category->image;

            $imagePath = $request->file('image')
                ->store('categories/images', 'public');

            $validated['image'] = $imagePath;
        } else {
            unset($validated['image']);
        }

        $category->update($validated);

        if (isset($oldImage) &&
            $oldImage &&
            $oldImage !== 'images/default-category.png' &&
            $oldImage !== $category->image) {

            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        Gate::authorize('delete', $category);

        $category->delete();

        if ($category->image &&
            $category->image !== 'images/default-category.png') {

            Storage::disk('public')->delete($category->image);
        }

        return redirect()->route('categories.index');
    }
}
