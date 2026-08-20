<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCsvImport;
use App\Http\Resources\CustomerResource;
use App\Jobs\ProcessCsvImport;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return CustomerResource::collection(Customer::all());
    }
    public function import(StoreCsvImport $request)
    {
        $path = $request->file('file')->store('imports');

        ProcessCsvImport::dispatch($path);

        return response()->json(['message' => 'CSV file uploaded, processing in background.'], 201);
    }
}
