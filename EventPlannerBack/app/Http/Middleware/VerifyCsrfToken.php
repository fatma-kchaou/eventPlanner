<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
  // app/Http/Middleware/VerifyCsrfToken.php
   protected $except = [
        'api/*', // désactive CSRF pour toutes les routes API
    ];


}
