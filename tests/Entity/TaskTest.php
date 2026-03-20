<?php

namespace App\Tests\Entity;

use App\Entity\Task;
use PHPUnit\Framework\TestCase;

class TaskTest extends TestCase
{
    public function testTitre(): void
    {
        $task = new Task();
        $task->setTitle('Ma tâche');

        $this->assertEquals('Ma tâche', $task->getTitle());
    }

    public function testStatut(): void
    {
        $task = new Task();
        $task->setStatus('à faire');

        $this->assertEquals('à faire', $task->getStatus());
    }

    public function testDate(): void
    {
        $task = new Task();
        $date = new \DateTimeImmutable();
        $task->setCreatedAt($date);

        $this->assertEquals($date, $task->getCreatedAt());
    }
}
