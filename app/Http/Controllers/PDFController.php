<?php



namespace App\Http\Controllers;

use App\Models\Candidat;
use App\Models\Personnel;

use Illuminate\Http\Request;
use setasign\Fpdi\Tcpdf\Fpdi;


class PDFController extends Controller
{
    public function ajouterInformations(Request $request)
    {
        //Insertion dans la table Candidat
        $pers = new Candidat();
        $nom = $request->nom;
        $prenom = $request->prenom;
        $ppr = $request->n_som;
        $grade = $request->grade;

        $pers->nom = $nom;
        $pers->prenom = $prenom;
        $pers->ppr = $ppr;
        $pers->id_grade = $grade;
        $pers->save();
        
        // Récupérer les données de l'utilisateur
        $nom = $request->nom;
        $prenom = $request->prenom;
        $ppr = $request->n_som;

        // Récupérer les informations de l'utilisateur depuis la base de données
        $data = Personnel::where('ppr', $ppr)->first();

        // Déterminer le chemin du fichier PDF en fonction du grade de l'utilisateur
        $cheminFichier = '';
        $nomFichier = "$nom $prenom.pdf";

        switch ($data->grade->libelle) {
            case 'PA':
                $cheminFichier = storage_path('app/public/pdf/pdf_pa.pdf');
                break;
            case 'PH':
                $cheminFichier = storage_path('app/public/pdf/pdf_ph.pdf');
                break;
            case 'PES':
                $cheminFichier = storage_path('app/public/pdf/pdf_pes.pdf');
                break;
            case 'TECH':
                $cheminFichier = public_path('storage/pdf/pdf_tech.pdf');
                break;
            default:
                // Traiter le cas où le grade n'est pas géré
                break;
        }

        // Créer un nouveau fichier PDF en ajoutant les informations de l'utilisateur
        $pdf = new Fpdi();
        $pdf->setSourceFile($cheminFichier);
        $tplIdx = $pdf->importPage(1);
        $pdf->addPage();
        $pdf->useTemplate($tplIdx);

        $pdf->SetFont('freeserif', '', 12);
        $pdf->SetXY(93, 87); 
        $pdf->Cell(100, 10, "$nom", 0, 1, 'L');

        $cheminNouveauFichier = storage_path('app/public/pdf/') . $nomFichier;
        $pdf->Output($cheminNouveauFichier, 'F');

        // Télécharger le nouveau fichier PDF
        return response()->download($cheminNouveauFichier, $nomFichier, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}


