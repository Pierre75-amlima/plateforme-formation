<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Certificat;
use App\Models\Cours;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    /**
     * Télécharger un certificat
     */
    public function download($id)
    {
        $user = Auth::guard('apprenants')->user() ?: Auth::guard('web')->user();

        if (!$user) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        $certificat = Certificat::with(['cour', 'user'])->findOrFail($id);

        // Vérifier que le certificat appartient à l'utilisateur connecté
        if ($certificat->user_id !== $user->id) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        // Générer le PDF du certificat
        $pdf = Pdf::loadView('certificates.template', [
            'certificat' => $certificat,
            'user' => $user,
            'cour' => $certificat->cour
        ]);

        $filename = 'certificat_' . $certificat->certificate_number . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Afficher un certificat
     */
    public function show($id)
    {
        $user = Auth::guard('apprenants')->user() ?: Auth::guard('web')->user();

        if (!$user) {
            return redirect('/login');
        }

        $certificat = Certificat::with(['cour', 'user'])->findOrFail($id);

        // Vérifier que le certificat appartient à l'utilisateur connecté
        if ($certificat->user_id !== $user->id) {
            abort(403, 'Accès non autorisé');
        }

        return view('certificates.show', compact('certificat', 'user'));
    }

    /**
     * Générer un certificat pour un cours terminé
     */
    public function generate(Request $request, $courId)
    {
        $user = Auth::guard('apprenants')->user();

        if (!$user) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        $cour = Cours::findOrFail($courId);

        // Vérifier si l'utilisateur a terminé le cours
        $historique = \App\Models\Historique::where('user_id', $user->id)
            ->where('cour_id', $courId)
            ->where('action', 'completed')
            ->first();

        if (!$historique) {
            return response()->json(['error' => 'Cours non terminé'], 400);
        }

        // Vérifier si un certificat existe déjà
        $existingCertificat = Certificat::where('user_id', $user->id)
            ->where('cour_id', $courId)
            ->first();

        if ($existingCertificat) {
            return response()->json(['certificat' => $existingCertificat], 200);
        }

        // Créer le certificat
        $certificat = Certificat::create([
            'user_id' => $user->id,
            'cour_id' => $courId,
            'certificate_number' => 'CERT-' . strtoupper(uniqid()),
            'score_obtenu' => $historique->score ?? 100,
            'date_emission' => now(),
            'duree_formation' => $cour->duree ?? 0,
        ]);

        return response()->json(['certificat' => $certificat], 201);
    }
}
