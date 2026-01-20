<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Exception;

class DocumentController extends Controller
{
    /**
     * Liste des documents
     */
    public function index()
    {
        $documents = Document::latest()->paginate(10);
        return view('admin.documents.index', compact('documents'));
    }

    public function search(Request $request)
{
    $query = Document::query();

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where('title', 'like', "%{$search}%")
              ->orWhere('document_type', 'like', "%{$search}%");
    }

    $documents = $query->orderBy('id', 'desc')->paginate(10);

    return view('admin.documents.index', compact('documents'));
}


    /**
     * Affiche le formulaire de création
     */
    public function create()
    {
        return view('admin.documents.create');
    }

    /**
     * Stocke un nouveau document
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'document_type' => 'required|string',
            'file'  => 'required|mimes:pdf,doc,docx,txt,xls,xlsx|max:4096',
        ]);

        try {
            // Préparer le nom de fichier et le stocker
            $filename = time() . '_' . preg_replace('/\s+/', '_', $request->file->getClientOriginalName());
            $path = $request->file('file')->storeAs('documents', $filename, 'public');

            // Créer le document avec user_id / uploaded_by
            Document::create([
                'title' => $request->title,
                'document_type' => $request->document_type,
                'file_path' => $path,
                'user_id' => Auth::id(),
                'uploaded_by' => Auth::id(),
            ]);

            return redirect()->route('admin.documents.index')
                             ->with('success', 'Document ajouté avec succès.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de l\'upload : ' . $e->getMessage());
        }
    }

    /**
     * Affiche le détail d’un document
     */
    public function show(Document $document)
    {
        return view('admin.documents.show', compact('document'));
    }

    /**
     * Affiche le formulaire d’édition
     */
    public function edit(Document $document)
    {
        return view('admin.documents.edit', compact('document'));
    }

    /**
     * Met à jour un document existant
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'document_type' => 'required|string',
            'file'  => 'nullable|mimes:pdf,doc,docx,txt,xls,xlsx|max:4096',
        ]);

        try {
            // Si un nouveau fichier est uploadé
            if ($request->hasFile('file')) {
                // Supprime l’ancien fichier si il existe
                if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                    Storage::disk('public')->delete($document->file_path);
                }

                $filename = time() . '_' . preg_replace('/\s+/', '_', $request->file->getClientOriginalName());
                $path = $request->file('file')->storeAs('documents', $filename, 'public');
                $document->file_path = $path;
            }

            $document->title = $request->title;
            $document->document_type = $request->document_type;
            // Optionnel : mettre à jour l'uploader
            $document->uploaded_by = Auth::id();
            $document->save();

            return redirect()->route('admin.documents.index')
                             ->with('success', 'Document mis à jour avec succès.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la mise à jour : ' . $e->getMessage());
        }
    }

    /**
     * Supprime un document
     */
    public function destroy(Document $document)
    {
        try {
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            $document->delete();

            return redirect()->route('admin.documents.index')
                             ->with('success', 'Document supprimé avec succès.');
        } catch (Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }
    
}
