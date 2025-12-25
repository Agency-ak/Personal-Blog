<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Posts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:outline-none focus:border-indigo-700 focus:ring focus:ring-indigo-200 active:bg-indigo-600 disabled:opacity-25 transition ease-in-out duration-150">
                        Add New post
                    </a>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto sm:px-6 mt-4 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Posts List Placeholder -->
                     <table cellpadding="10" cellspacing="0" class="w-full table-auto">
                        <thead>
                            <tr class="border-b border-gray-500">
                                <th class="text-left text-lg font-black">Post Name</th>
                                <th class="text-left text-lg font-black">Category</th>
                                <th class="text-left text-lg font-black">Created At</th>
                                <th class="text-left text-lg font-black">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            @foreach($posts as $post)
                            <tr class="border-b border-gray-500">
                                <td class="text-left text-lg font-light"><a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a></td>
                                <td class="text-left text-lg font-light">{{ $post->category->name }}</td>
                                <td class="text-left text-lg font-light">{{ $post->created_at }}</td>
                                <td class="text-left text-lg font-light">
                                    <a href="{{ route('posts.show', $post->id) }}" class="text-indigo-600 hover:text-indigo-900"><i class="fa-regular fa-eye"></i></a>
                                    <a href="{{ route('posts.edit', $post->id) }}" class="text-indigo-600 hover:text-indigo-900"><i class="fa-regular fa-pen-to-square"></i></a>
                                    <form onsubmit="return confirm('Are you sure you want to delete this post?')" action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900"><i class="fa-regular fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
