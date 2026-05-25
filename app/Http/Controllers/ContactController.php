<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    /**
     * Mostrar formulario
     */
    public function show()
    {
        return view('contact.show');
    }

    /**
     * Procesar formulario
     */
    public function store(Request $request)
    {
        /**
         * HONEYPOT
         * Si el bot llena este campo oculto -> rechazo
         */
        if ($request->filled('website')) {

            return back()->withErrors([
                'bot' => 'Actividad sospechosa detectada.'
            ]);
        }

        /**
         * CAMPO INVISIBLE EXTRA
         */
        if ($request->filled('nickname')) {

            return back()->withErrors([
                'bot' => 'Formulario inválido.'
            ]);
        }

        /**
         * TIME-TRAP
         * Rechazar si envían demasiado rápido (<2 segundos)
         */
        $loadedAt = (int) $request->input('form_loaded_at');

        if ((time() - $loadedAt) < 2) {

            return back()->withErrors([
                'bot' => 'Formulario enviado demasiado rápido.'
            ]);
        }

        /**
         * VALIDACIÓN NORMAL
         */
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:120'
            ],

            'email' => [
                'required',
                'email',
                'max:180'
            ],

            'message' => [
                'required',
                'string',
                'min:10',
                'max:2000'
            ],

        ]);

        /**
         * GUARDAR EN BD
         */
        Contact::create([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'message' => $validated['message'],

            'ip_address' => $request->ip(),

        ]);

        return back()->with('status',
            'Mensaje enviado correctamente.');
    }
}