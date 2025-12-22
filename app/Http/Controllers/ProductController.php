<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Traits\Response;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProductCollection;
use App\Filters\ProductFilter;

class ProductController extends Controller
{
    use Response;

    public function index(Request $request, ProductFilter $filter)
    {
        try {
            $limit   = $request->limit ?? 10;
            $orderBy = $request->orderBy ?? 'id';
            $sortBy  = $request->sortBy ?? 'desc';

            $product = Product::filter($filter)
                ->orderBy($orderBy, $sortBy)
                ->paginate($limit);
            return ProductResource::collection($product);
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }

    public function store(StoreProductRequest $request)
    {
        try {
            $product = Product::create([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'price' => $request->input('price'),
                'stock' => $request->input('stock')
            ]);

            return $this->successResponse(
                ProductResource::make($product),
                'Product created successfully',
                201
            );
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }

    public function show($id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return $this->notFoundResponse();
            }

            return $this->successResponse(data: ProductResource::make($product));
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }

    public function update(UpdateProductRequest $request, $id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return $this->notFoundResponse();
            }

            $product->update([
                'name' => $request->input('name'),
                'description' => $request->input('description'),
                'price' => $request->input('price'),
                'stock' => $request->input('stock')
            ]);

            return $this->successResponse(
                $product,
                'Product updated successfully'
            );
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }

    public function destroy($id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return $this->notFoundResponse();
            }

            $product->delete();
            return $this->successResponse(message:'Product deleted successfully');
        } catch (\Exception $e) {
            \Log::error([$e->getMessage(), $e->getLine(), $e->getFile()]);
            return $this->errorResponse('Server Error');
        }
    }
}
