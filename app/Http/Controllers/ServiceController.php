<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('welcome', compact('services'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'service' => 'required|string',
            'message' => 'required|string',
        ]);

        // Ici vous pouvez ajouter l'envoi d'email ou sauvegarder en BDD
        // Pour l'instant on retourne juste un succès

        return back()->with('success', 'شكراً! تم إرسال طلبك بنجاح. سنتصل بك قريباً.');
    }

    public function services()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('services', compact('services'));
    }
}
