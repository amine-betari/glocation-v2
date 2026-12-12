<?php

namespace App\EventSubscriber;

use App\Entity\Contrat;
use App\Entity\Facture;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityUpdatedEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class ContractInvoiceSubscriber implements EventSubscriberInterface
{
    public function __construct(private readonly EntityManagerInterface $entityManager) {}

    public static function getSubscribedEvents(): array
    {
        return [
            AfterEntityPersistedEvent::class => 'afterPersist',
            AfterEntityUpdatedEvent::class => 'afterUpdate',
        ];
    }

    public function afterPersist(AfterEntityPersistedEvent $event): void
    {
        $contract = $event->getEntityInstance();
        if (!$contract instanceof Contrat) {
            return;
        }

        $contract->setNumContrat(sprintf('LOC%s-%d', date('Ym'), $contract->getId()));
        $invoice = new Facture();
        $invoice->setNumFacture(sprintf('MA%s-%d', date('Ym'), $contract->getId()));
        $this->synchronizeInvoice($contract, $invoice);
        $contract->setFacture($invoice);
        $this->entityManager->persist($invoice);
        $this->entityManager->flush();
    }

    public function afterUpdate(AfterEntityUpdatedEvent $event): void
    {
        $contract = $event->getEntityInstance();
        if (!$contract instanceof Contrat || null === $contract->getFacture()) {
            return;
        }

        $this->synchronizeInvoice($contract, $contract->getFacture());
        $this->entityManager->flush();
    }

    private function synchronizeInvoice(Contrat $contract, Facture $invoice): void
    {
        $invoice->setNombre($contract->getNombre());
        $invoice->setJours($contract->getJours());
        $invoice->setMois($contract->getMois());
        $invoice->setHeureSupp($contract->getHeureSupp());
        $invoice->setPrixUnit($contract->getPrixUnit());
        $invoice->setTotalTcc($contract->getTotalTcc());
        $invoice->setFraisRemise($contract->getFraisRemise());
        $invoice->setTotalTccApayer($contract->getTotalTccApayer());
    }
}
