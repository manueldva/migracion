<?php

namespace App\Http\Controllers;

use App\Models\Reception;
use Illuminate\Http\Request;

class ReceptionPrintController extends Controller
{
    public function __invoke(Reception $reception)
    {
        return view('receptions.print', compact('reception'));
    }
}
