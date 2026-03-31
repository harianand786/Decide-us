<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::latest()->paginate(20);
        return view('admin.clients.index', compact('clients'));
    }

    public function show($id)
    {
        $client = Client::findOrFail($id);
        $inquiries = \App\Models\Inquiry::where('email', $client->email)->latest()->get();
        return view('admin.clients.show', compact('client', 'inquiries'));
    }
}
