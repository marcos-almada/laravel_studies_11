<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Novo Post
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto mt-20 bg-white p-10 shadow-lg rounded-lg">

        <form action="#" method="post">
            @csrf

            <div class="mb-5">
                <label for="title" class="block text-sm font-medium text-gray-700">Título</label>
                <input type="text" name="title" id="title" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                @error('title')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="block text-sm font-medium text-gray-700">Conteúdo</label>
                <textarea name="content" id="content" rows="5" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required></textarea>
                @error('content')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <div class="md-3 flex justify-between">
                <a href="{{ route('dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Cancelar
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Criar Post
                </button>
            </div>

        </form>

</x-app-layout>
