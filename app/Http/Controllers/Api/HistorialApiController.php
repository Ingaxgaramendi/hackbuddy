<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Maquina;

class HistorialApiController extends Controller
{
    public function index()
    {
        return Maquina::with('simulacion')->where('user_id', auth()->user()->id)->get();
    }
}
