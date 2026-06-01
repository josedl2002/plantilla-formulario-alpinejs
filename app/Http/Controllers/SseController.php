<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SseController extends Controller
{
    public function sse()
    {
        abort(404);
    }
}
