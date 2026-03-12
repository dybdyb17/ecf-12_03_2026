<?php

namespace App\Tests\Repository;

use App\Entity\Task;
use App\Repository\TaskRepository;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Doctrine\ORM\EntityManagerInterface;

class TaskRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $entityManager;
    private TaskRepository $taskRepository;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = static::getContainer()->get('doctrine')->getManager();
        $this->taskRepository = $this->entityManager->getRepository(Task::class);
    }

    public function testSaveTask(): void
    {
        $task = new Task();
        $task->setTitle('Test repo');
        $task->setDescription('Description repo');
        $task->setStatus(false);

        $this->entityManager->persist($task);
        $this->entityManager->flush();

        $found = $this->taskRepository->find($task->getId());

        $this->assertNotNull($found);
        $this->assertSame('Test repo', $found->getTitle());
    }

    public function testFindAll(): void
    {
        $task = new Task();
        $task->setTitle('Tâche 1');
        $task->setDescription('Desc 1');
        $task->setStatus(false);

        $this->entityManager->persist($task);
        $this->entityManager->flush();

        $tasks = $this->taskRepository->findAll();

        $this->assertGreaterThanOrEqual(1, count($tasks));
    }

    public function testRemoveTask(): void
    {
        $task = new Task();
        $task->setTitle('À supprimer');
        $task->setDescription('Sera supprimée');
        $task->setStatus(false);

        $this->entityManager->persist($task);
        $this->entityManager->flush();

        $id = $task->getId();

        $this->entityManager->remove($task);
        $this->entityManager->flush();

        $found = $this->taskRepository->find($id);
        $this->assertNull($found);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->entityManager->close();
    }
}
