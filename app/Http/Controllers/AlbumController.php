<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;

class AlbumController extends Controller implements HasMiddleware
{
    /**
     * Middleware para proteger las rutas de álbumes.
     */
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    /**
     * GET /albums — Listar álbumes del usuario
     */
    public function index()
    {
        // Eager loading: carga álbumes + conteo de fotos en una sola consulta
        $albums = Auth::user()
            ->albums()
            ->withCount('photos')
            ->latest()
            ->get();

        return view('albums.index', compact('albums'));
    }

    /**
     * GET /albums/{album} — Ver un álbum específico y sus fotos
     */
    public function show(Album $album)
    {
        // Verificar que el álbum pertenece al usuario autenticado
        abort_if($album->user_id !== Auth::id(), 403);

        // Cargar las fotos del álbum (eager loading)
        $album->load('photos');

        return view('albums.show', compact('album'));
    }

    /**
     * POST /albums — Guardar un nuevo álbum
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
        ]);

        Auth::user()->albums()->create([
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('albums.index')
            ->with('success', 'Álbum creado exitosamente.');
    }

    /**
     * DELETE /albums/{album} — Eliminar un álbum
     */
    public function destroy(Album $album)
    {
        abort_if($album->user_id !== Auth::id(), 403);
        
        $album->delete(); // El método 'cascade' en la migración borrará sus fotos en automático

        return back()->with('success', 'Álbum eliminado de forma definitiva.');
    }
}