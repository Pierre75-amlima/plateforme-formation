<?php

namespace App\Http\Controllers;

use App\Models\Certificat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class CertificatController extends Controller
{
    /**
     * Afficher les certificats de l'utilisateur
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $certificats = Certificat::with(['cour', 'user'])
            ->where('user_id', $user->id)
            ->orderBy('date_emission', 'desc')
            ->get();

        return response()->json(['certificats' => $certificats]);
    }

    /**
     * Télécharger un certificat
     */
    public function download($id)
    {
        $user = Auth::user();
        $certificat = Certificat::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        if (!$certificat->download_url) {
            // Générer le PDF si pas encore généré
            $pdfPath = $this->generateCertificatePDF($certificat);
            $certificat->update(['download_url' => $pdfPath]);
        }

        $filePath = storage_path('app/public' . $certificat->download_url);

        if (!file_exists($filePath)) {
            return response()->json(['error' => 'Certificat non trouvé'], 404);
        }

        return response()->download($filePath, $certificat->certificate_number . '.pdf');
    }

    /**
     * Afficher un certificat
     */
    public function show($id)
    {
        $user = Auth::user();
        $certificat = Certificat::with(['cour', 'user'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return response()->json(['certificat' => $certificat]);
    }

    /**
     * Générer le PDF du certificat
     */
    private function generateCertificatePDF(Certificat $certificat)
    {
        $data = [
            'certificat' => $certificat,
            'user' => $certificat->user,
            'cour' => $certificat->cour,
        ];

        $pdf = Pdf::loadView('certificates.template', $data);

        $filename = $certificat->certificate_number . '.pdf';
        $path = 'certificates/' . $filename;

        Storage::disk('public')->put($path, $pdf->output());

        return '/' . $path;
    }

    /**
     * Renvoyer le certificat par email
     */
    public function resendEmail($id)
    {
        $user = Auth::user();
        $certificat = Certificat::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        try {
            $this->sendCertificateByEmail($certificat);
            return response()->json(['message' => 'Certificat renvoyé par email']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors de l\'envoi'], 500);
        }
    }

    /**
     * Envoyer le certificat par email
     */
    private function sendCertificateByEmail(Certificat $certificat)
    {
        try {
            \Illuminate\Support\Facades\Mail::to($certificat->user->email)->send(new \App\Mail\CertificateMail($certificat));
            $certificat->update(['sent_by_email' => true]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Erreur lors de l\'envoi du certificat par email: ' . $e->getMessage());
        }
    }
}
