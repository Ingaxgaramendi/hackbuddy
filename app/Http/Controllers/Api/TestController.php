<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TestAutomatico;

class TestController extends Controller
{
    public function index($simulacion_id)
    {
        return response()->json(
            TestAutomatico::where('simulacion_id', $simulacion_id)->get()
        );
    }
}