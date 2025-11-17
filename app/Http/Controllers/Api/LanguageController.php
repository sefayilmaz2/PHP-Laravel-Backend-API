<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Translation;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    /**
     * Get all active languages
     */
    public function index()
    {
        $languages = Language::where('is_active', true)
            ->orderBy('is_default', 'desc')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $languages
        ], 200);
    }

    /**
     * Get translations for a specific language
     */
    public function translations($code, Request $request)
    {
        $language = Language::where('code', $code)->where('is_active', true)->first();

        if (!$language) {
            return response()->json([
                'success' => false,
                'message' => 'Language not found'
            ], 404);
        }

        $query = Translation::where('language_id', $language->id);

        // Filter by group if provided
        if ($request->has('group')) {
            $query->where('group', $request->group);
        }

        $translations = $query->get()->mapWithKeys(function ($item) {
            return [$item->key => $item->value];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'language' => $language,
                'translations' => $translations
            ]
        ], 200);
    }
}

