<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Post Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">


                    <h1 class="text-2xl font-semibold mb-2">{{ $post->title }}</h1>
                    <hr class=" bg-gray-300  mb-4 border-0 h-px dark:bg-gray-500">
                    <h2 class="text-base font-semibold mb-2">Category: <a class="hover:text-blue-500" href="{{ route('categories.show', $post->category->id) }}">{{ $post->category->name }}</a></h2>
                    <h2 class="text-base font-semibold mb-2">Created At: {{ $post->created_at->format('F j, Y, g:i a') }}</h2>
                    <hr class=" bg-gray-300  mb-4 border-0 h-px dark:bg-gray-500">
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Content</h3>
                        <p>
                            {{$post->text}}
                        </p>
                    </div>

                    <a href="{{ route('posts.edit', $post->id) }}" class="text-blue-500 hover:underline block mt-4 ">Edit Post</a>
                </div>
            </div>
        </div>
       
    </div>
</x-app-layout>
