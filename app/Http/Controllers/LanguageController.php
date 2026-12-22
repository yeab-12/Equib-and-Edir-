<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class LanguageController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        $validated = Validator::make(
            ['locale' => $locale],
            ['locale' => ['required', 'string', Rule::in(array_keys(config('app.supported_locales')))]],
        )->validate();

        $request->session()->put('locale', $validated['locale']);

        if ($request->user()) {
            $request->user()->update(['preferred_language' => $validated['locale']]);
        }

        return back();
    }
}
