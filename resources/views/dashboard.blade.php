<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Posts
        </h2>
    </x-slot>

    <div class="py-10">

        {{-- create post --}}
        @can('post.create')
            <div class="max-w-7xl mx-auto px-8 mb-6">
                <a href="{{ route('posts.create') }}" class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded">
                    Create Post
                </a>
            </div>
        @endcan

        @foreach ($posts as $post)

            <x-post-component :post="$post" />

        @endforeach

    </div>
</x-app-layout>
