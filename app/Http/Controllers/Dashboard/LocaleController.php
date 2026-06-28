<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\Controller;

class LocaleController extends Controller
{
    /**
     * Switch the application locale and redirect back.
     */
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        $available = config('app.available_locales', ['en', 'ar']);

        if (! in_array($locale, $available, true)) {
            return Redirect::back();
        }

        session()->put('locale', $locale);

        return Redirect::back();
    }
}
