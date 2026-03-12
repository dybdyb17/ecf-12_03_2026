<?php

namespace App\Tests\Entity;

use App\Entity\Task;
use PHPUnit\Framework\TestCase;

class TaskTest extends TestCase
{
    public function testTaskInitialization(): void
    {
        $task = new Task();

        $this->assertNull($task->getTitle());
        $this->assertNull($task->getDescription());
        $this->assertFalse($task->isStatus());
        $this->assertNotNull($task->getCreatedAt());
        $this->assertNull($task->getUpdatedAt());
    }

    public function testSetTitle(): void
    {
        $task = new Task();
        $task->setTitle('Ma tâche');

        $this->assertSame('Ma tâche', $task->getTitle());
    }

    public function testSetDescription(): void
    {
        $task = new Task();
        $task->setDescription('Une description');

        $this->assertSame('Une description', $task->getDescription());
    }

    public function testSetStatus(): void
    {
        $task = new Task();
        $task->setStatus(true);

        $this->assertTrue($task->isStatus());
    }

    public function testSetUpdatedAt(): void
    {
        $task = new Task();
        $date = new \DateTime();
        $task->setUpdatedAt($date);

        $this->assertSame($date, $task->getUpdatedAt());
    }
}
