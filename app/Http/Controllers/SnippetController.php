<?php

namespace App\Http\Controllers;

use App\Models\Snippet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Jobs\SummarizeSnippetJob;

class SnippetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // Get only the snippets belonging to the logged-in user
        $snippets = Auth::user()->snippets()->latest()->get();
        
        return view('snippets.index', compact('snippets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        // 1. Create the snippet (summary starts as null)
        $snippet = auth()->user()->snippets()->create($validated);

        // 2. Dispatch the background job
        SummarizeSnippetJob::dispatch($snippet);

        return redirect()->route('snippets.index')->with('success', 'Snippet saved! AI summary is being generated...');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Snippet $snippet)
    {
        // Security Check: Ensure the user owns this snippet
        if ($snippet->user_id !== Auth::id()) {
            abort(403);
        }

        $snippet->delete();

        return redirect()->route('snippets.index')->with('success', 'Snippet deleted successfully.');
    }
}
