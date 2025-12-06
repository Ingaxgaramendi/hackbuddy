<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LogWeb;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function store(Request $request)
    {
        $log = LogWeb::create($request->all());

        return response()->json([
            'message' => 'Log registrado',
            'log'     => $log
        ]);
    }
}