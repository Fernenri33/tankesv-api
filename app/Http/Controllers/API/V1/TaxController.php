<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaxRequest;
use App\Http\Requests\UpdateTaxRequest;
use App\Models\Tax;

class TaxController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->successResponse(Tax::all(),'api.taxes.retrived');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaxRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] ??= true;

        $tax = Tax::create($data);

        return $this->createdResponse($tax, 'api.taxes.created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tax $tax)
    {
        return $this->successResponse($tax,'api.taxes.retrieved_single');
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(UpdateTaxRequest $request, Tax $tax)
    {
        $tax->update($request->validated());

        return $this->successResponse($tax, 'api.taxes.updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tax $tax)
    {
        $tax->delete();

        return $this->successResponse($tax,'api.taxes.deleted');
    }
}
