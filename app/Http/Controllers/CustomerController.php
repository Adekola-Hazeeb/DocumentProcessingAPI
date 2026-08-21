<?php

namespace App\Http\Controllers;


use App\Http\Resources\CustomerResource;
use App\Http\Requests\StoreCsvRequest;
use App\Jobs\ImportCsvJob;
use App\Models\Customer;
use App\Models\Import;

class CustomerController extends Controller
{
    public function index()
    {
        return CustomerResource::collection(Customer::all());
    }

    public function import(StoreCsvRequest $request)
    {
        $path = $request->file('file')->store('imports');

        $import = Import::create(['file_path' => $path]);

        ImportCsvJob::dispatch($import);

        return response()->json([
            'message' => 'Import started.',
            'import_id' => $import->id,
        ], 202);
    }

    public function importStatus(Import $import)
    {
        return response()->json([
            'id' => $import->id,
            'status' => $import->status,
            'progress' => "{$import->processed_rows}/{$import->total_rows}",
        ]);
    }
}