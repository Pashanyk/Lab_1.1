<?php

namespace App\Http\Controllers;

use App\Models\Filter;
use Illuminate\Http\Request;

class FilterController extends Controller
{
    public function index()
    {
        $filters = Filter::withCount('blogs')
            ->orderBy('filter_name')
            ->paginate(10);

        return view('filter.index', compact('filters'));
    }

    public function create()
    {
        return view('filter.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'filter_name' => ['required', 'string', 'max:100', 'unique:filter,filter_name'],
        ]);

        Filter::create($data);

        return redirect()->route('filter.index')->with('success', 'Мітку створено.');
    }

    public function edit(Filter $filter)
    {
        return view('filter.edit', compact('filter'));
    }

    public function update(Request $request, Filter $filter)
    {
        $data = $request->validate([
            'filter_name' => [
                'required',
                'string',
                'max:100',
                'unique:filter,filter_name,' . $filter->filter_id . ',filter_id',
            ],
        ]);

        $filter->update($data);

        return redirect()->route('filter.index')->with('success', 'Мітку оновлено.');
    }

    public function destroy(Filter $filter)
    {
        $filter->delete();

        return redirect()->route('filter.index')->with('success', 'Мітку видалено.');
    }
}
