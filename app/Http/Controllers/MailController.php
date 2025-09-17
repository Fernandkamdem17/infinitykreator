<?php

namespace App\Http\Controllers;

use App\Notifications\ContactTraitement;
use App\Notifications\FooterContactTraitement;
use App\Notifications\QuoteTraitement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class MailController extends Controller
{
    public function index(Request $request)
    {
        // Validation simple
        try {
            $request->validate(
                [
                    'name' => 'required|string',
                    'email' => 'required|email',
                    'subject' => 'required|string',
                    'message' => 'required|string',
                ],
                [],
                [
                    'name' => 'nom',
                    'email' => 'd\'adresse mail',
                    'subject' => 'sujet',
                    'message' => 'message',
                ]

            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Redirige vers le formulaire + ancre #myFromContact
            $e->redirectTo(url()->previous() . '#myFromContact');
            throw $e;
        }

        $data = [
            'subject' => $request->subject,
            'nom' => $request->name,
            'message' => $request->message,
            'email' => $request->email,
        ];

        // Notification directe vers votre email
        Notification::route('mail', 'infinitykreator5@gmail.com')
            ->notify(new ContactTraitement($data));


        try {
            return redirect(url()->previous() . '#myFromContact')
                ->with('success', 'Votre message a été envoyé avec succès !');
        } catch (\Exception $e) {
            return redirect(url()->previous() . '#myFromContact')
                ->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }


    public function index1(Request $request)
    {
        try {
            $request->validate(
                [
                    'email' => 'required|email',
                    'phone' => [
                        'required',
                        'regex:/^\+?[0-9]{6,15}$/'
                    ],
                    'service' => 'required|string',
                    'date' => 'required|date_format:d/m/Y',
                    'project' => 'required|string',
                ],
                [],
                [
                    'email' => 'd\'adresse email',
                    'phone' => 'téléphone',
                    'service' => 'service',
                    'date' => 'date',
                    'project' => 'projet',
                ]
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Redirige vers le formulaire + ancre #quote
            $e->redirectTo(url()->previous() . '#quote');
            throw $e;
        }

        $data = [
            // 'subject' => "Demande de Devis",
            'email' => $request->email,
            'phone' => $request->phone,
            'service' => $request->service,
            'date' => $request->date,
            'project' => $request->project,
        ];

        // Notification directe vers votre email
        Notification::route('mail', 'infinitykreator5@gmail.com')
            ->notify(new QuoteTraitement($data));

        try {
            return redirect(url()->previous() . '#quote')
                ->with('success', 'Votre message a été envoyé avec succès !');
        } catch (\Exception $e) {
            return redirect(url()->previous() . '#quote')
                ->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }


    public function index2(Request $request)
    {
        try {
            $request->validate(
                [
                    'email' => 'required|email',
                    'name' => 'required|string',
                    'requestt' => 'required|string',
                ],
                [],
                [
                    'email' => 'd\'adresse email',
                    'name' => 'nom',
                    'requestt' => 'requête',
                ]
            );
        } catch (\Illuminate\Validation\ValidationException $e) {
            $e->redirectTo(url()->previous() . '#myFooterContact');
            throw $e;
        }

        $data = [
            'email' => $request->email,
            'name' => $request->name,
            'requestt' => $request->requestt,
        ];

        // Notification directe vers votre email
        Notification::route('mail', 'infinitykreator5@gmail.com')
            ->notify(new FooterContactTraitement($data));

        try {
            return redirect(url()->previous() . '#myFooterContact')
                ->with('success', 'Succès d\'envoi!');
        } catch (\Exception $e) {
            return redirect(url()->previous() . '#myFooterContact')
                ->with('error', 'Erreur. Veuillez réessayer.');
        }
    }
}
