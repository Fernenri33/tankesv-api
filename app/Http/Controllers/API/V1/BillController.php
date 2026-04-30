<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBillRequest;
use App\Http\Requests\UpdateBillRequest;
use App\Models\Bill;
use Illuminate\Http\Request;

class BillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bills = Bill::paginate(10);

        return $this->successResponse($bills, 'api.bill.retrieved');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBillRequest $request)
    {
        $bill = Bill::create($request->validated());

        return $this->successResponse($bill, 'api.bill.created', 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Bill $bill)
    {
        return $this->successResponse($bill, 'api.bill.retrieved_single');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBillRequest $request, Bill $bill)
    {
        $bill->update($request->validated());

        return $this->successResponse($bill, 'api.bill.updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bill $bill)
    {
        $bill->delete();

        return $this->successResponse(null, 'api.bill.deleted');
    }
}