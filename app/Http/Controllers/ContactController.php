<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class ContactController extends Controller
{
    // Mostrar formulario de contacto.
    public function show()
    {
        $admin = User::where('role', 'admin')
            ->whereNotNull('phone')
            ->first();

        $adminPhone = $admin ? $admin->phone : null;

        return view('pages.contact', compact('adminPhone'));
    }

    // Procesar y enviar el mensaje por correo.
    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:25',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:3000',
        ]);

        $adminEmails = User::where('role', 'admin')
            ->whereNotNull('email')
            ->pluck('email')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($adminEmails)) {
            return back()
                ->withInput()
                ->with('error', 'No se encontró un correo de administrador.');
        }

        try {
            Mail::raw(
                "Nuevo mensaje recibido desde BENEXPRESS\n\n" .
                "Nombre: {$data['name']}\n" .
                "Correo: {$data['email']}\n" .
                "Teléfono: " . ($data['phone'] ?: 'No proporcionado') . "\n" .
                "Asunto: {$data['subject']}\n\n" .
                "Mensaje:\n{$data['message']}",
                function ($mail) use ($adminEmails, $data) {
                    $mail->to($adminEmails)
                        ->replyTo($data['email'], $data['name'])
                        ->subject('Contacto BENEXPRESS: ' . $data['subject']);
                }
            );

            return back()->with(
                'success',
                '¡Tu mensaje fue enviado correctamente! Gracias por contactar a BENEXPRESS.'
            );

        } catch (\Exception $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'No fue posible enviar el mensaje. Inténtalo nuevamente más tarde.');
        }
    }
}