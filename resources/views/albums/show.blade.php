<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <a href="{{ route('albums.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 font-semibold mb-1 block">&larr; Volver a mis álbumes</a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $album->title }}
                </h2>
            </div>
            <button x-data="" x-on:click="$dispatch('open-modal', 'subir-foto')" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                + Añadir Foto
            </button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if($album->description)
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                    <p class="text-gray-700 text-sm">{{ $album->description }}</p>
                </div>
            @endif

            {{-- Grid de Fotos --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @forelse($album->photos as $photo)
                    <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-200 flex flex-col justify-between">
                        <img src="{{ $photo->url }}" alt="{{ $photo->caption }}" class="w-full h-48 object-cover">
                        
                        @if($photo->caption)
                            <div class="p-4 border-b border-gray-100">
                                <p class="text-sm text-gray-600 italic">"{{ $photo->caption }}"</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="col-span-1 sm:col-span-2 md:col-span-4 bg-white p-12 rounded-lg text-center border border-gray-200">
                        <p class="text-gray-500">Este álbum no tiene fotos todavía. ¡Sube la primera!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Modal para Subir Foto --}}
    <x-modal name="subir-foto" focusable>
        <form action="#" method="POST" class="p-6">
            @csrf
            <h2 class="text-lg font-medium text-gray-900 mb-4">
                Añadir Nueva Foto
            </h2>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">URL de la Imagen</label>
                <input type="url" name="url" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" required placeholder="https://ejemplo.com/imagen.jpg">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Descripción / Leyenda (Opcional)</label>
                <input type="text" name="caption" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Ej. Una tarde en la playa">
            </div>

            <div class="flex justify-end space-x-3">
                <button type="button" x-on:click="$dispatch('close')" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                    Cancelar
                </button>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Guardar Foto
                </button>
            </div>
        </form>
    </x-modal>
</x-app-layout>