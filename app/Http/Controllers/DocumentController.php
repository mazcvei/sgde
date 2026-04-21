<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Http\Requests\UpdateDocumentRequest;
use App\Models\AuditLog;
use App\Models\Document;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function documentsEmployee(User $user)
    {
        $documents = \App\Models\Document::where('user_id', $user->id)
            ->with('category', 'user')
            ->latest()
            ->get();
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => \App\Enums\ActionType::VIEW_EMPLOYEE_DOCUMENTS,
            'entity_type' => \App\Enums\EntityType::EMPLOYEE,
            'description' => "Documentos del empleado visualizados: {$user->name} {$user->lastname}"
        ]);

        return view('documents.index', compact('documents'));
    }

    public function myDocuments()
    {
        $documents = \App\Models\Document::where('user_id', auth()->id())->with('category', 'user')->latest()->get();
        return view('documents.index', compact('documents'));
    }

    public function index()
    {
        $documents = \App\Models\Document::with('category', 'user')->latest()->get();

        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('documents.create', compact('categories'));
    }

    public function show(Document $document)
    {
        if ($document->user_id !== auth()->id() && !is_admin()) {
            abort(403, 'No autorizado');
        }
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => \App\Enums\ActionType::VIEW_DOCUMENT,
            'entity_type' => \App\Enums\EntityType::DOCUMENT,
            'description' => "Documento visualizado: {$document->title}"
        ]);
        return view('documents.show', compact('document'));
    }   

    public function store(StoreDocumentRequest $request)
    {

        DB::beginTransaction();
        try {

            $document = new \App\Models\Document();

            $document->description = $request->input('description');
            $document->category_id = $request->input('category_id');

            $document->user_id = auth()->id();


            if ($request->has('filepond')) {
                $data = $request->input('filepond'); 
                $decoded = json_decode($data, true);
                $document->title = $request->input('title') . ' (' . $decoded['name'] . ')';
                $base64 = $decoded['data'];
                $decodedFile = base64_decode($base64);
                $filename = $decoded['name'];
                Storage::disk('local')->put('documents/' . $filename, $decodedFile);
                $document->file_path = $filename;
                $document->sha = hash('sha256', $decodedFile);
                $document->size = $decoded['size'];
                $document->mime_type = $decoded['type'];
            }

            $document->save();
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => \App\Enums\ActionType::CREATE_DOCUMENT,
                'entity_type' => \App\Enums\EntityType::DOCUMENT,
                'description' => "Documento creado: {$document->title}"
            ]);
            DB::commit();
            return redirect()->route('document.create')->with('success', 'Documento creado correctamente.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors('Ha ocurrido un error al crear el documento. Inténtalo de nuevo.');
        }
    }
    public function download(Document $document)
    {

        if ($document->user_id !== auth()->id() && !is_admin()) {
            abort(403, 'No autorizado');
        }

        $path = storage_path('app/documents/' . $document->file_path);

        if (!file_exists($path)) {
            abort(404);
        }
       
        return response()->download($path);
    }

    public function edit(Document $document)
    {
        if ($document->user_id !== auth()->id() && !is_admin()) {
            abort(403, 'No autorizado');
        }

        $categories = \App\Models\Category::all();
        return view('documents.edit', compact('document', 'categories'));
    }

    public function update(UpdateDocumentRequest $request, Document $document)
    {
      
        $document->update([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id
        ]);
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => \App\Enums\ActionType::UPDATE_DOCUMENT,
            'entity_type' => \App\Enums\EntityType::DOCUMENT,
            'description' => "Documento actualizado: {$document->title}"
        ]);

        return redirect()
            ->route('documents.my')
            ->with('success', 'Documento actualizado correctamente.');
    }

    public function destroy(Request $request, Document $document)
    {
        if ($document->user_id !== auth()->id() && !is_admin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'No tienes permiso para eliminar este archivo.'
                ], 403);
            }

            abort(403, 'No tienes permiso para eliminar este archivo.');
        }

        if ($document->file_path && Storage::exists($document->file_path)) {
            Storage::delete($document->file_path);
        }

        $document->delete();
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => \App\Enums\ActionType::DELETE_DOCUMENT,
            'entity_type' => \App\Enums\EntityType::DOCUMENT,
            'description' => "Documento eliminado: {$document->title}"
        ]);


        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Documento eliminado correctamente.'
            ]);
        }

        return redirect()
            ->route('documents.my')
            ->with('success', 'Documento eliminado correctamente.');
    }
}
