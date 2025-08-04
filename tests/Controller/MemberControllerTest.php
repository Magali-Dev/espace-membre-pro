<?php
// tests/Controller/MemberControllerTest.php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MemberControllerTest extends WebTestCase
{
public function testEspaceMembreRouteIsProtectedOrExists(): void
{

$client = static:: createClient();

$client->request('GET', '/espace-membre' );

// Soit redirection vers login (protection), soit succès si déjà configuré autrement
$status = $client->getResponse()->getStatusCode();
$this->assertTrue(
in_array($status, [200, 302, 303, 401, 403]),
sprintf('Réponse attendue 200/302/303/401/403, obtenu %d', $status)

);
}
}