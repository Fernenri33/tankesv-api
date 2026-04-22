<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->successResponse(Unit::all(), 'api.units.retrieved');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('api.units.validation_failed', 422, $validator->errors()->toArray());
        }

        $unit = Unit::create($validator->validated());

        return $this->createdResponse($unit, 'api.units.created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Unit $unit)
    {
        return $this->successResponse($unit, 'api.units.retrieved_single');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Unit $unit)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:100',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse('api.units.validation_failed', 422, $validator->errors()->toArray());
        }

        $unit->update($validator->validated());

        return $this->successResponse($unit, 'api.units.updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Unit $unit)
    {
        $unit->delete();

        return $this->successResponse($unit, 'api.units.deleted');
    }
}
