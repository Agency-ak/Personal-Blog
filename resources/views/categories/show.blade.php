<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Category Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h1 class="text-2xl font-bold mb-4">{{ $category->name }}</h1>
                    <h2 class="text-xl font-semibold mb-2">Posts in this Category:</h2>
                    <ul class="list-disc list-inside mb-4">
                        @foreach($category->posts as $post)
                            <li><a class="hover:text-blue-500" href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a></li>
                        @endforeach
                    </ul>
                    
                    <a href="{{ route('categories.edit', $category->id) }}" class="text-blue-500 hover:underline block mt-4 ">Edit Category</a>
                </div>
            </div>
        </div>
       
    </div>
</x-app-layout>
