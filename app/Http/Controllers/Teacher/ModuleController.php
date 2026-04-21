<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
        ]);

        Module::create($validated);

        return response()->json(['success' => true, 'message' => 'Module created successfully']);
    }

    public function update(Request $request, Module $module)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'nullable|string|max:255',
        ]);

        $module->update($validated);

        return response()->json(['success' => true, 'message' => 'Module updated successfully']);
    }

    public function destroy(Module $module)
    {
        $module->delete();
        return response()->json(['success' => true, 'message' => 'Module deleted successfully']);
    }
}
