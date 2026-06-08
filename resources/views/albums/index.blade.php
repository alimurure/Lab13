<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Mis Álbumes') }}
            </h2>
            <button x-data="" x-on:click="$dispatch('open-modal', 'crear-album')" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                + Nuevo Álbum
            </button>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Alerta de éxito --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-r-md shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Grid de Álbumes --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($albums as $album)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 flex flex-col justify-between p-6">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $album->title }}</h3>
                            <p class="text-sm text-gray-500 mb-4">
                                {{ $album->photos_count }} foto(s)
                            </p>
                            @if($album->description)
                                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $album->description }}</p>
                            @endif
                        </div>
                        
                        <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-100">
                            <a href="{{ route('albums.show', $album) }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-indigo-700">
                                Ver fotos
                            </a>

                            <form action="{{ route('albums.destroy', $album) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Seguro que deseas eliminar este álbum y todas sus fotos?')" class="text-xs text-red-600 hover:text-red-900 font-semibold uppercase tracking-widest">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-3 bg-white p-6 rounded-lg text-center border border-gray-200">
                        <p class="text-gray-500">No tienes álbumes aún. ¡Crea el primero!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Modal Crear Álbum (Componente nativo de Laravel Breeze) --}}
    <x-modal name="crear-album" focusable>
        <form action="{{ route('albums.store') }}" method="POST" class="p-6">
            @csrf
            <h2 class="text-lg font-medium text-gray-900 mb-4">
                Nuevo Álbum
            </h2>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Título</label>
                <input type="text" name="title" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required placeholder="Ej. Vacaciones 2026">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Descripción (Opcional)</label>
                <textarea name="description" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Breve descripción del álbum..."></textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" x-on:click="$dispatch('close')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                    Cancelar
                </button>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                    Crear Álbum
                </button>
            </div>
        </form>
    </x-modal>
</x-app-layout>