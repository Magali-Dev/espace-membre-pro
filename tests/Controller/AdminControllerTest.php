<?php
// tests/Controller/AdminControllerTest.php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AdminControllerTest extends WebTestCase
{
    public function testEspaceAdminRouteIsProtectedOrExists(): void
{
        $client = static:: createClient();

        $client->request('GET', '/espace-admin' );

        $status = $client->getResponse()->getStatusCode();
        $this->assertTrue(
            in_array($status, [200, 302, 303, 401, 403]),
            sprintf('Réponse attendue 200/302/303/401/403, obtenu %d', $status)

);

}

}