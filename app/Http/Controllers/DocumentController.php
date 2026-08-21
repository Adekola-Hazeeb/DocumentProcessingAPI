<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Resources\DocumentResource;
use App\Jobs\ProcessDocument;
use App\Models\Document;

class DocumentController extends Controller
{
    public function index()
    {
        return DocumentResource::collection(Document::latest()->get());
    }

    public function show(Document $document)
    {
        return new DocumentResource($document);
    }

    public function store(StoreDocumentRequest $request)
    {
        $path = $request->file('file')->store('documents', 'public');

        $document = Document::create([
            'name' => $request->file('file')->getClientOriginalName(),
            'file_path' => $path,
        ]);

        ProcessDocument::dispatch($document);

        return (new DocumentResource($document))
            ->additional(['message' => 'Document uploaded, processing in background.'])
            ->response()
            ->setStatusCode(202);
    }
}