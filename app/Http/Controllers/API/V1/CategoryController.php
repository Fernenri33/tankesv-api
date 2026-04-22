<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->successResponse(Category::all(),'api.categories.retrived');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'img' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('api.categories.validation_failed', 422, $validator->errors()->toArray());
        }

        $category = Category::create($validator->validated());

        return $this->createdResponse($category, 'api.categories.created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return $this->successResponse($category,'api.categories.retrieved_single');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:100',
            'description' => 'nullable|string',
            'img' => 'sometimes|required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('api.categories.validation_failed', 422, $validator->errors()->toArray());
        }

        $category->update($validator->validated());

        return $this->successResponse($category, 'api.categories.updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        
        return $this->successResponse($category, 'api.units.deleted');    }
}
