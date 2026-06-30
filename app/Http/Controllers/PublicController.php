<?php

namespace App\Http\Controllers;

use App\Models\Campaign;

class PublicController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::all();
        return view('public.index', compact('campaigns'));
    }
}
