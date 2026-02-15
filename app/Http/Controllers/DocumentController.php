<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    private const ALLOWED_MIMES = 'pdf,doc,docx,xls,xlsx,txt,csv,odt,ods,ppt,pptx,png,jpg,jpeg';
    private const MAX_FILE_SIZE = 10240; // 10 Mo

    public function index()
    {
        $documents = Document::with('employee')->latest()->paginate(10);
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        $employees = Employee::orderBy('nom')->get();
        return view('documents.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fichier' => 'nullable|file|mimes:'.self::ALLOWED_MIMES.'|max:'.self::MAX_FILE_SIZE,
            'employee_id' => 'required|exists:employees,id',
        ]);

        $data = $request->only(['titre', 'description', 'employee_id']);
        if ($request->hasFile('fichier')) {
            $data['fichier'] = $request->file('fichier')->store('documents', 'public');
        }
        Document::create($data);

        return redirect()->route('documents.index')
            ->with('success', 'Document créé avec succès.');
    }

    public function show(Document $document)
    {
        $document->load('employee');
        return view('documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        $employees = Employee::orderBy('nom')->get();
        return view('documents.edit', compact('document', 'employees'));
    }

    public function update(Request $request, Document $document)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fichier' => 'nullable|file|mimes:'.self::ALLOWED_MIMES.'|max:'.self::MAX_FILE_SIZE,
            'employee_id' => 'required|exists:employees,id',
        ]);

        $data = $request->only(['titre', 'description', 'employee_id']);
        if ($request->hasFile('fichier')) {
            if ($document->fichier) {
                Storage::disk('public')->delete($document->fichier);
            }
            $data['fichier'] = $request->file('fichier')->store('documents', 'public');
        }
        $document->update($data);

        return redirect()->route('documents.index')
            ->with('success', 'Document mis à jour avec succès.');
    }

    public function destroy(Document $document)
    {
        if ($document->fichier) {
            Storage::disk('public')->delete($document->fichier);
        }
        $document->delete();

        return redirect()->route('documents.index')
            ->with('success', 'Document supprimé avec succès.');
    }

    public function download(Document $document)
    {
        if (!$document->fichier || !Storage::disk('public')->exists($document->fichier)) {
            abort(404, 'Fichier introuvable.');
        }
        return Storage::disk('public')->download(
            $document->fichier,
            basename($document->fichier)
        );
    }
}
