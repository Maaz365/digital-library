<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function addLanguage()
    {
        return view('languages.add_language');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:languages,name'
        ]);

        Language::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Language added successfully');
    }


    public function editLanguage(Language $language)
    {
        return view('languages.edit_language', compact('language'));
    }
    public function update(Request $request, $id)
    {
        $language = Language::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:languages,name,' . $language->id
        ]);

        $language->update([
            'name' => $request->name
        ]);

        return back()->with('success', 'Language updated successfully');
    }

    public function destroy($id)
    {
        $language = Language::findOrFail($id);

        $language->delete();

        return back()->with('success', 'Language deleted successfully');
    }

    public function allLanguages()
    {
        $languages = Language::latest()->get();

        return view('languages.all_languages', compact('languages'));
    }
}
