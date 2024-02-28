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
        
        $ppr = $request->input('n_som');
        $data = Personnel::where('ppr', $ppr)->first();
    if($data->grade->libelle == 'PA'){
        
        $pdfExist = storage_path('app/public/pdf/pdf_pa.pdf');

        
        $pdf = new Fpdi();
        $pdf->setSourceFile($pdfExist);
        $tplIdx = $pdf->importPage(1);
        $pdf->addPage();
        $pdf->useTemplate($tplIdx);

        
        $nom = $request->input('nom');
        $prenom = $request->input('prenom');
        $pdf->SetFont('freeserif', '', 12);
        
        $pdf->SetXY(93, 87); 
        $pdf->Cell(100, 10, "$nom", 0, 1, 'L');

        
        $nomFichier = "$nom " . "$prenom" . '.pdf';
        $cheminFichier = storage_path('app/public/pdf/pdf_pa.pdf');
        $pdf->Output($cheminFichier, 'F');

        
        return response()->download($cheminFichier, $nomFichier, [
            'Content-Type' => 'application/pdf',
        ]);
    }
    
    if($data->grade->libelle == 'PH'){
        
        $pdfExist = storage_path('app/public/pdf/pdf_ph.pdf');

        
        $pdf = new Fpdi();
        $pdf->setSourceFile($pdfExist);
        $tplIdx = $pdf->importPage(1);
        $pdf->addPage();
        $pdf->useTemplate($tplIdx);

        
        $nom = $request->input('nom');
        $prenom = $request->input('prenom');
        $pdf->SetFont('freeserif', '', 12);
        
        $pdf->SetXY(93, 87); 
        $pdf->Cell(100, 10, "$nom", 0, 1, 'L');

        
        $nomFichier = "$nom " . "$prenom" . '.pdf';
        $cheminFichier = storage_path('app/public/pdf/pdf_ph.pdf');
        $pdf->Output($cheminFichier, 'F');

        
        return response()->download($cheminFichier, $nomFichier, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    if($data->grade->libelle == 'PES'){
        
        $pdfExist = storage_path('app/public/pdf/pdf_pes.pdf');
        
        $pdf = new Fpdi();
        $pdf->setSourceFile($pdfExist);
        $tplIdx = $pdf->importPage(1);
        $pdf->addPage();
        $pdf->useTemplate($tplIdx);

        
        $nom = $request->input('nom');
        $prenom = $request->input('prenom');
        $pdf->SetFont('freeserif', '', 12);
        
        $pdf->SetXY(93, 87); 
        $pdf->Cell(100, 10, "$nom", 0, 1, 'L');

        
        $nomFichier = "$nom " . "$prenom" . '.pdf';
        $cheminFichier = storage_path('app/public/pdf/pdf_pes.pdf');
        $pdf->Output($cheminFichier, 'F');

        
        return response()->download($cheminFichier, $nomFichier, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    if($data->grade->libelle == 'TECH'){
        
        $pdfExist = public_path('storage/pdf/pdf_tech.pdf');

        
        $pdf = new Fpdi();
        $pdf->setSourceFile($pdfExist);
        $tplIdx = $pdf->importPage(1);
        $pdf->addPage();
        $pdf->useTemplate($tplIdx);

        
        $nom = $request->input('nom');
        $prenom = $request->input('prenom');
        $pdf->SetFont('freeserif', '', 12);
        
        $pdf->SetXY(93, 87); 
        $pdf->Cell(100, 10, "$nom", 0, 1, 'L');

        
        $nomFichier = "$nom " . "$prenom" . '.pdf';
        $cheminFichier = public_path("storage/pdf/{pdf_tech.pdf}");
        $pdf->Output($cheminFichier, 'F');

        
        return response()->download($cheminFichier, $nomFichier, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    }
}

