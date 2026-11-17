<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('title_bn', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $documents = $query->paginate(15)->withQueryString();

        return view('backend.documents.index', compact('documents'));
    }

    public function create()
    {
        return view('backend.documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'title_bn'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:constitution,bylaw,notice,other',
            'file'        => 'required|file|mimes:pdf|max:10240', // max 10MB
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();

        // Store under storage/app/public/documents
        $path = $file->store('documents', 'public');

        Document::create([
            'title'       => $request->title,
            'title_bn'    => $request->title_bn,
            'description' => $request->description,
            'type'        => $request->type,
            'file_path'   => $path,
            'file_name'   => $originalName,
            'file_size'   => $file->getSize(),
            'is_active'   => true,
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->route('backend.documents.index')
            ->with('success', 'ডকুমেন্ট সফলভাবে আপলোড হয়েছে।');
    }

    public function show(Document $document)
    {
        return view('backend.documents.show', compact('document'));
    }
    public function edit(Document $document)
    {
        return view('backend.documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'title_bn'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'type'        => 'required|in:constitution,bylaw,notice,other',
            'file'        => 'nullable|file|mimes:pdf|max:10240', // optional — replace only if provided
        ]);

        $data = [
            'title'       => $request->title,
            'title_bn'    => $request->title_bn,
            'description' => $request->description,
            'type'        => $request->type,
        ];

        if ($request->hasFile('file')) {
            // পুরনো ফাইল মুছে নতুনটা বসানো হচ্ছে
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            $file = $request->file('file');
            $data['file_path'] = $file->store('documents', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        $document->update($data);

        return redirect()->route('backend.documents.index')
            ->with('success', 'ডকুমেন্ট সফলভাবে আপডেট হয়েছে।');
    }

    public function preview(Document $document)
    {
        $fullPath = Storage::disk('public')->path($document->file_path);

        if (! file_exists($fullPath)) {
            abort(404, 'ফাইল খুঁজে পাওয়া যায়নি।');
        }

        return response()->file($fullPath, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $document->file_name . '"',
        ]);
    }

    public function toggleActive(Document $document)
    {
        $document->update(['is_active' => ! $document->is_active]);

        return back()->with('success', 'স্ট্যাটাস পরিবর্তন হয়েছে।');
    }

    public function destroy(Document $document)
    {
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'ডকুমেন্ট মুছে ফেলা হয়েছে।');
    }

    public function download(Document $document)
    {
        $fullPath = Storage::disk('public')->path($document->file_path);

        if (! file_exists($fullPath)) {
            abort(404, 'ফাইল খুঁজে পাওয়া যায়নি।');
        }

        return response()->download($fullPath, $document->file_name);
    }
}
