<?php 
include("assets/fpdf/fpdf.php");
include("assets/fpdf/font/unifont/DejaVuSans.php");
include("config/dbcon.php");

$sql = "SELECT agents.*, demande_Bourse.*
                            FROM demande_Bourse
                            INNER JOIN agents ON demande_bourse.id_ut_bour_fk = agents.id WHERE demande_bourse.ver_doyen='verify' 
                            AND demande_bourse.ver_sgr='verify' AND demande_bourse.ver_sgac='no_verify'";
$result = $con->query($sql);
$row = $result->fetch_assoc();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('times','B',14);

// En-tête
$pdf->Cell(0,10,utf8_decode("UNIVERSITÉ EVANGELIQUE EN AFRIQUE"),0,1,'C');
$pdf->SetFont('times','',12);
$pdf->Cell(0,10,utf8_decode("B.P. 3323 et 266 Bukavu/ République Démocratique du Congo"),0,1,'C');
$pdf->Cell(0,10,utf8_decode("E-mail : ueabukavu@yahoo.fr"),0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('times','B',12);
$pdf->Cell(0,10,utf8_decode("SECRETARIAT GENERAL CHARGE DE LA RECHERCHE"),0,1,'C');
$pdf->Ln(5);
$pdf->Cell(0,10,utf8_decode("DOCUMENT DE RÉGLEMENTATION DE LA MOBILITÉ DES ENSEIGNANTS"),0,1,'C');
$pdf->Ln(5);

// Corps du document
$pdf->SetFont('times','',12);

$sections = [
    "Information sur le requérant",
    "Noms : ...............................................................",
    "Grade : ..............................................................",
    "Contacts : E-mail et téléphone : ....................................",
    "Faculté : ............................................................",
    "Département : .......................................................",
    "",
    "Information sur la mobilité (joindre tous les documents y relatifs)",
    "Type de mobilité : a. Formation doctorale b. Séminaire c. Conférence d. Post-doctorant e. Autre (à préciser) : ..........",
    "Objectif de la mobilité : ...........................................",
    "Durée du séjour : ..................................................",
    "NB. Si plus de 3 mois, demander une mise en disponibilité",
    "Nom de l’organisation d’accueil : ..................................",
    "Nom du programme d’intervention : ..................................",
    "Date probable de : départ .......... de retour ..........",
    "Financement de la mobilité couvert par : ...........................",
    "Soutient requis de la part de l’UEA (si pas de financement) : ......",
    "Date et signature du requérant : ...................................",
    "",
    "Situation des prestations à la faculté d’attache et avis du Doyen (joindre le document y relatif)",
    "Charge horaire prévu au cours de l’année académique ...............",
    "Charge horaire déjà prestée au cours de l’année académique : .......",
    "Nombre d’étudiants sous encadrement et leur niveau d’avancement : ..",
    "Avis du Doyen de la Faculté : ......................................",
    "Justification de l’avis : ..........................................",
    "",
    "Avis des autorités de l’Université",
    "Avis du Secrétaire Général chargé de la Recherche : ................",
    "Avis du Secrétaire Général Académique : ............................",
    "",
    "Décision du comité de gestion :",
    "Autorisé à la mobilité et à garder son salaire",
    "Autorisé à la mobilité avec majoration du salaire",
    "Autorisé à la mobilité avec détachement de l’université",
    "Autorisé à la mobilité avec suppression du salaire",
    "Autorisé à la mobilité avec mise en disponibilité",
    "Non autorisé à la mobilité",
    "",
    "Autorisation de la Rectrice",
    "Date et signature",
];

foreach ($sections as $line) {
    $pdf->MultiCell(0,10,utf8_decode($line));
}

// Pied de page
$pdf->Ln(10);
$pdf->SetFont('Arial','I',10);
$pdf->Cell(0,10,utf8_decode("NB. Ce document est à déposer dans un délai minimum de 30 jours avant la date de départ"),0,1,'C');

// Sortie
$pdf->Output("I","Mobilite_UEA.pdf");


?>