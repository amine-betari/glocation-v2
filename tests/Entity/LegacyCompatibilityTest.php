<?php

namespace App\Tests\Entity;

use App\Entity\User;
use App\Entity\Vehicule;
use PHPUnit\Framework\TestCase;

final class LegacyCompatibilityTest extends TestCase
{
    public function testLegacyRolesRemainUsableBySymfonySecurity(): void
    {
        $user = (new User())->setRoles(['ROLE_ADMIN']);

        self::assertSame(['ROLE_ADMIN', 'ROLE_USER'], $user->getRoles());
    }

    public function testVehicleSlugIsGeneratedWithoutGedmo(): void
    {
        $vehicle = new Vehicule();
        $vehicle->setMatricule('12345 - A - 48');

        self::assertSame('12345-a-48', $vehicle->getSlug());
    }
}
