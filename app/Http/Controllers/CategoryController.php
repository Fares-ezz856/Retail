<?php

namespace App\Http\Controllers;

use App\ApiResponse;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    use ApiResponse;
    public function index(){
        $category=Category::all();
        return $this->success('Categories retrieved successfully',200,$category);
    }
    public function store(CategoryRequest $request){
        $validated=$request->validated();
        $category=Category::create($validated);
        return $this->success('Category created successfully',201);
    }
    public function show($id){
        $category=Category::find($id);
        if(!$category){
            return $this->error('Category not found',404);
        }
        return $this->success('Category retrieved successfully',200,$category);
    }
    public function update(Request $request,$id){
        $category=Category::find($id);
        if(!$category){
            return $this->error('Category not found',404);
        }
        $validated=$request->validate([
            'name'=>'required|string|max:255',
        ]);

        $category->update($validated);
        return $this->success('Category updated successfully',200,$category);
    }
    public function destroy($id){
        $category=Category::find($id);
        if(!$category){
            return $this->error('Category not found',404);
        }
        $category->delete();
        return $this->success('Category deleted successfully',200);
    }
}
