<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Remove any accidental output that may have been emitted before controller runs.
     */
    protected function cleanOutput(): void
    {
        // clear all output buffers
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
    }
    public function index(Request $request)
    {
        $this->cleanOutput();
        $query = Item::query();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
    $this->cleanOutput();
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'code' => 'required|unique:items',
            'status' => 'required|in:active,inactive',
        ]);

        return response()->json(Item::create($validated), 201);
    }

    public function show(Item $item)
    {
    $this->cleanOutput();
        return response()->json($item);
    }

    // Render a server-side detail page for an item (lookup by uuid so we can
    // render a friendly message instead of a 404 when missing)
    public function webShow($uuid)
    {
        $this->cleanOutput();
        $item = Item::where('uuid', $uuid)->first();
        if (! $item) {
            return view('items.notfound', ['uuid' => $uuid]);
        }

        return view('items.show', ['item' => $item]);
    }

    // Render server-side edit page (lookup by uuid)
    public function webEdit($uuid)
    {
        $this->cleanOutput();
        $item = Item::where('uuid', $uuid)->first();
        if (! $item) {
            return view('items.notfound', ['uuid' => $uuid]);
        }

        return view('items.edit', ['item' => $item]);
    }

    public function update(Request $request, Item $item)
    {
    $this->cleanOutput();
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'code' => 'required|unique:items,code,' . $item->id,
            'status' => 'required|in:active,inactive',
        ]);

        $item->update($validated);

        return response()->json($item);
    }

    public function destroy(Item $item)
    {
    $this->cleanOutput();
        $item->delete();

        return response()->noContent();
    }

    // Web delete that redirects back to home with a flash message
    public function webDestroy($uuid)
    {
        $this->cleanOutput();
        $item = Item::where('uuid', $uuid)->first();
        if (! $item) {
            return redirect('/')->with('status', 'Item not found');
        }

        $item->delete();
        return redirect('/')->with('status', 'Item deleted');
    }

    // Handle web update from server-rendered form
    public function webUpdate(Request $request, $uuid)
    {
        $this->cleanOutput();
        $item = Item::where('uuid', $uuid)->first();
        if (! $item) {
            return redirect('/')->with('status', 'Item not found');
        }

        $validated = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'code' => 'required|unique:items,code,' . $item->id,
            'status' => 'required|in:active,inactive',
        ]);

        $item->update($validated);

    return redirect()->route('items.show', ['item' => $item->uuid])->with('status', 'Item updated');
    }
}
