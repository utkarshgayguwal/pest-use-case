<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Traits\Response;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CategoryCollection;
use App\Filters\CategoryFilter;

class CategoryController extends Controller
{
    use Response;

    public function index(Request $request, CategoryFilter $filter)
    {
        try {
            $limit   = $request->limit ?? 10;
            $orderBy = $request->orderBy ?? 'id';
            $sortBy  = $request->sortBy ?? 'desc';

            $category = Category::filter($filter)
                ->orderBy($orderBy, $sortBy)
                ->paginate($limit);
            return CategoryResource::collection($category);
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }

    public function store(StoreCategoryRequest $request)
    {
        try {
            $category = Category::create([
                'name' => $request->input('name'),
                'description' => $request->input('description')
            ]);

            return $this->successResponse(
                $category,
                'Category created successfully'
            );
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }

    public function show($id)
    {
        try {
            $category = Category::find($id);
            
            if (!$category) {
                return $this->notFoundResponse();
            }

            return $this->successResponse(data: CategoryResource::make($category));
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }

    public function update(UpdateCategoryRequest $request, $id)
    {
        try {
            $category = Category::find($id);
            
            if (!$category) {
                return $this->notFoundResponse();
            }

            $category->update([
                'name' => $request->input('name'),
                'description' => $request->input('description')
            ]);

            return $this->successResponse(
                $category,
                'Category updated successfully'
            );
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }

    public function destroy($id)
    {
        try {
            $category = Category::find($id);
            
            if (!$category) {
                return $this->notFoundResponse();
            }

            $category->delete();
            return $this->successResponse(message:'Category deleted successfully');
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }
}