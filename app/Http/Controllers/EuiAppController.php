<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EuiAppController extends Controller
{
    /**
     * Serve the built eUI Angular shell so client-side routes (e.g. /app/screen/countries) resolve on reload.
     *
     * Static assets under public/app are served directly by the web server; only unknown paths reach here.
     */
    public function __invoke(): BinaryFileResponse
    {
        $index = public_path('app/index.html');

        abort_unless(is_file($index), 503, 'The eUI frontend has not been built yet. Run `npm --prefix frontend run build` or `php artisan dev`.');

        return response()->file($index, ['Cache-Control' => 'no-cache']);
    }
}
