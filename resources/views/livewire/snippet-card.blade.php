<div class="bg-white p-4 shadow rounded border-l-4 border-indigo-500 relative" 
     @if(!$snippet->summary) wire:poll.3s @endif
     x-data="{ copied: false }">
    
    <div class="flex justify-between items-start mb-2">
        <h3 class="font-bold text-lg">{{ $snippet->title }}</h3>
        
        <button 
            @click="navigator.clipboard.writeText(`{{ addslashes($snippet->content) }}`); 
                    copied = true; 
                    setTimeout(() => copied = false, 2000)"
            class="text-xs bg-gray-100 hover:bg-gray-200 text-gray-600 px-2 py-1 rounded transition"
        >
            <span x-show="!copied">Copy Code</span>
            <span x-show="copied" class="text-green-600 font-bold">Copied!</span>
        </button>
    </div>
    
    @if($snippet->summary)
        <p class="text-sm italic text-gray-600 mb-2">✨ AI Summary: {{ $snippet->summary }}</p>
    @else
        <p class="text-sm text-amber-600 animate-pulse mb-2">⌛ AI is thinking...</p>
    @endif

    <pre class="language-php"><code>{{ $snippet->content }}</code></pre>

    <div class="mt-4 flex justify-end">
        <form action="{{ route('snippets.destroy', $snippet) }}" method="POST" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-400 hover:text-red-600 text-xs">
                Delete Snippet
            </button>
        </form>
    </div>
</div>