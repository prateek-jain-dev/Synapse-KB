<x-app-layout>
    <x-slot name="header">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Code Snippets') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm mb-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>- {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('snippets.store') }}" method="POST">
                    @csrf
                    <input type="text" name="title" placeholder="Title (e.g. Laravel Auth)" class="w-full mb-2 rounded border-gray-300">
                    <textarea name="content" placeholder="Paste code here..." class="w-full mb-2 rounded border-gray-300"></textarea>
                    <x-primary-button>Save Snippet</x-primary-button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($snippets as $snippet)
                    <livewire:snippet-card :snippet="$snippet" :key="$snippet->id" />
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>