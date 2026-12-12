<?php

namespace App\Controller;

use App\Entity\Contrat;
use Knp\Bundle\SnappyBundle\Snappy\Response\PdfResponse;
use Knp\Snappy\Pdf;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContractPdfController extends AbstractController
{
    #[Route('/admin/contrat/{id}/pdf', name: 'admin_contrat_pdf', methods: ['GET'])]
    public function __invoke(#[MapEntity] Contrat $contract, Pdf $pdf): Response
    {
        $departure = clone $contract->getDateDepart();
        $departure->setTime(0, 0);
        $returnTime = $contract->getDateRetour()?->format('H:i') ?? '—';

        $html = $this->renderView('contract/pdf.html.twig', [
            'contrat' => $contract,
            'nbrJours' => $departure->diff($contract->getDateRetourPrevu())->format('%a jours'),
            'heureDepart' => $contract->getDateDepart()->format('H:i'),
            'heureRetour' => $returnTime,
        ]);

        return new PdfResponse($pdf->getOutputFromHtml($html), ($contract->getNumContrat() ?: 'contrat').'.pdf');
    }
}
