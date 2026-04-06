<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class OuvrageTest extends WebTestCase
{
    public function testPageCatalogueLivres(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/livre');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1');
        $this->assertSelectorTextContains('h1', 'Catalogue');

        echo "\n✅ Test page catalogue réussi !\n";
    }

    public function testPageCatalogueContientRecherche(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/livre');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('input[name="search"]');

        echo "\n✅ Test barre de recherche réussie !\n";
    }

    public function testRechercheOuvrage(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/livre?search=test');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1');

        echo "\n✅ Test recherche ouvrage réussie !\n";
    }
}