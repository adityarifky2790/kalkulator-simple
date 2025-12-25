<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function index()
    {
        return view('calculator', ['result' => null]);
    }

    public function calculate(Request $request)
    {
        $expression = $request->input('expression');
        $result = null;

        try {
            // evaluasi sederhana (hanya + - * /)
            $result = eval("return $expression;");
        } catch (\Throwable $e) {
            $result = 'Error';
        }

        return view('calculator', compact('result', 'expression'));
    }
}
