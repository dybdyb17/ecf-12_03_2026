<?php

namespace App\Tests\Controller;

use App\Entity\Task;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class TaskControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $manager;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->manager = static::getContainer()->get('doctrine')->getManager();
    }

    public function testIndex(): void
    {
        $this->client->request('GET', '/task');

        self::assertResponseStatusCodeSame(200);
    }

    public function testNew(): void
    {
        $this->client->request('GET', '/task/new');

        self::assertResponseStatusCodeSame(200);

        $this->client->submitForm('Enregistrer', [
            'task[title]' => 'Tâche de test',
            'task[description]' => 'Description de test',
        ]);

        self::assertResponseRedirects('/task');
    }

    public function testShow(): void
    {
        $task = new Task();
        $task->setTitle('Tâche show');
        $task->setDescription('Description show');

        $this->manager->persist($task);
        $this->manager->flush();

        $this->client->request('GET', '/task/' . $task->getId());

        self::assertResponseStatusCodeSame(200);
    }

    public function testEdit(): void
    {
        $task = new Task();
        $task->setTitle('Avant modif');
        $task->setDescription('Desc avant');

        $this->manager->persist($task);
        $this->manager->flush();

        $this->client->request('GET', '/task/' . $task->getId() . '/edit');

        $this->client->submitForm('Modifier', [
            'task[title]' => 'Après modif',
            'task[description]' => 'Desc après',
        ]);

        self::assertResponseRedirects('/task');
    }

    public function testDelete(): void
    {
        $task = new Task();
        $task->setTitle('À supprimer');
        $task->setDescription('Sera supprimée');

        $this->manager->persist($task);
        $this->manager->flush();

        $this->client->request('GET', '/task/' . $task->getId());

        $this->client->submitForm('Supprimer');

        self::assertResponseRedirects('/task');
    }
}
