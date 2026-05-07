<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class FormulaireCeeController extends Controller
{
    public function index()
    {
        return view('formulaire');
    }

    public function genererPdf(Request $request)
    {
        $validated = $request->validate([
            'references' => ['nullable', 'string', 'max:255'],

            'q1_devis_prime_cee' => ['required', 'in:Oui,Non'],
            'q2_date_signature_correcte' => ['required', 'in:Oui,Non'],
            'q2_date_si_non' => ['nullable', 'string', 'max:100'],

            'q3_type_eclairage' => ['required', 'in:Public,Privé'],
            'q4_remplacement_luminaires' => ['required', 'in:Oui,Non'],

            'q5_type_eclairage_precedent' => ['nullable', 'string', 'max:1000'],

            'q6_raccorde_reseau' => ['required', 'in:Oui,Non'],
            'q7_piquets_solaires' => ['required', 'in:Oui,Non'],

            'q8_societe_realisation' => ['required', 'in:Oui,Non'],
            'q8_societe_si_non' => ['nullable', 'string', 'max:255'],

            'q9_nombre_luminaires' => ['nullable', 'string', 'max:100'],
            'q10_luminaires_interieur' => ['required', 'in:Oui,Non'],

            'nom' => ['nullable', 'string', 'max:150'],
            'prenom' => ['nullable', 'string', 'max:150'],
            'date_signature' => ['nullable', 'date'],
            'signature' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['date_signature_formatee'] = !empty($validated['date_signature'])
            ? Carbon::parse($validated['date_signature'])->format('d/m/Y')
            : '';

        $pdf = Pdf::loadView('pdf.formulaire-cee', [
            'data' => $validated,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('attestation-informations-cee.pdf');
    }
}
