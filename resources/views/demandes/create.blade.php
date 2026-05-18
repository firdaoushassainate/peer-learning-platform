<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Demander une séance</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4">
        <div class="bg-white rounded-lg shadow p-6">

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('demandes.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Sujet</label>
                    <input type="text" name="sujet" value="{{ old('sujet') }}"
                           class="w-full border rounded px-3 py-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" rows="4"
                              class="w-full border rounded px-3 py-2" required>{{ old('description') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full bg-green-600 text-white py-3 rounded hover:bg-green-700 font-medium">
                    Envoyer la demande
                </button>
            </form>
        </div>
    </div>
</x-app-layout>