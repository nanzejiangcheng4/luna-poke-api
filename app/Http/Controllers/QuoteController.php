<?php

namespace App\Http\Controllers;
use App\Models\Quote;

class QuoteController extends Controller
{
    public function index()
    {
        dd(get_class_methods(Quote::class));
        return [
            [
                'id' => 1,
                'message' => 'んなあああ！',
            ],
            [
                'id' => 2,
                'message' => 'お菓子を食べるのら！',
            ],
        ];
    }
}
