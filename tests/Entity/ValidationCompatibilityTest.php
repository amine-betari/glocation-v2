<?php

namespace App\Tests\Entity;

use App\Entity\Contrat;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ValidationCompatibilityTest extends KernelTestCase
{
    public function testContractRequiresAllHistoricalMandatoryDates(): void
    {
        self::bootKernel();
        $contract = new Contrat();
        $contract->setDateRetourPrevu(new \DateTime('2027-01-03'));

        $violations = self::getContainer()->get(ValidatorInterface::class)->validate($contract);
        $paths = [];

        foreach ($violations as $violation) {
            $paths[] = $violation->getPropertyPath();
        }

        self::assertContains('dateRetour', $paths);
        self::assertContains('locataire', $paths);
        self::assertContains('vehicule', $paths);
    }

    public function testContractRejectsDepartureAfterReturn(): void
    {
        self::bootKernel();
        $contract = new Contrat();
        $contract->setDateDepart(new \DateTime('2027-01-10 10:00'));
        $contract->setDateRetour(new \DateTime('2027-01-09 10:00'));
        $contract->setDateRetourPrevu(new \DateTime('2027-01-09'));

        $violations = self::getContainer()->get(ValidatorInterface::class)->validate($contract);
        $dateErrors = [];

        foreach ($violations as $violation) {
            if ('dateDepart' === $violation->getPropertyPath()) {
                $dateErrors[] = (string) $violation->getMessage();
            }
        }

        self::assertContains('La date de départ doit être inférieure aux dates de retour', $dateErrors);
    }
}
