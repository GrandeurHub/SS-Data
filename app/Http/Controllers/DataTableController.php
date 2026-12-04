<?php

namespace App\Http\Controllers;

use App\Models\DataTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The editable "Available Data Tables" table under Directories.
 * Everyone can read it; only administrators (see routes/web.php) can add, edit or delete rows.
 */
class DataTableController extends Controller
{
    public function index(): JsonResponse
    {
        $rows = DataTable::query()
            ->orderBy('no')
            ->orderBy('id')
            ->get()
            ->map(fn (DataTable $row) => $row->toRow());

        return response()->json(['rows' => $rows]);
    }

    public function store(Request $request): JsonResponse
    {
        $attributes = $request->validate($this->rules(creating: true));

        // A new row goes to the end of the list unless a number was typed in.
        $attributes['no'] ??= ((int) DataTable::withTrashed()->max('no')) + 1;

        $row = DataTable::create($attributes);

        return response()->json($row->toRow(), 201);
    }

    /** Edits one or more cells of a row: only the fields that were sent are changed. */
    public function update(Request $request, DataTable $dataTable): JsonResponse
    {
        $dataTable->update($request->validate($this->rules(creating: false)));

        return response()->json($dataTable->toRow());
    }

    /** Soft delete: the row disappears from the table but stays in the database. */
    public function destroy(DataTable $dataTable): JsonResponse
    {
        $dataTable->delete();

        return response()->json(['deleted' => true]);
    }

    private function rules(bool $creating): array
    {
        $title = $creating ? ['required'] : ['sometimes', 'required'];

        return [
            'no' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:100000'],
            'title' => [...$title, 'string', 'max:1000'],
            'tags' => ['sometimes', 'nullable', 'string', 'max:500'],
            'earliest' => ['sometimes', 'nullable', 'string', 'max:255'],
            'latest' => ['sometimes', 'nullable', 'string', 'max:255'],
            'time_scale' => ['sometimes', 'nullable', 'string', 'max:255'],
            'frequency' => ['sometimes', 'nullable', 'string', 'max:255'],
            'dissemination' => ['sometimes', 'nullable', 'string', 'max:255'],
            'source' => ['sometimes', 'nullable', 'string', 'max:255'],
            'date_browsed' => ['sometimes', 'nullable', 'date'],
            'date_downloaded' => ['sometimes', 'nullable', 'date'],
            'url' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'remarks' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}
