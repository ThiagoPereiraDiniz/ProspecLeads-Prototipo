<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::latest()->get();
        return view('admin', compact('leads'));
    }

    public function store(Request $request)
    {
        Lead::create($request->all());
        return redirect('/admin');
    }
}
