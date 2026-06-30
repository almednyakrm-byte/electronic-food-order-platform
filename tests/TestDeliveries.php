<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\DeliveriesController;
use App\Repository\DeliveriesRepository;
use App\Entity\Delivery;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Paginator\PaginationInterface;
use Symfony\Component\Paginator\PaginatorInterface;

class TestDeliveries extends TestCase
{
    private $controller;
    private $repository;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock('PDO');
        $this->repository = $this->createMock(DeliveriesRepository::class);
        $this->controller = new DeliveriesController($this->repository);
    }

    public function testGetDeliveries(): void
    {
        $deliveries = [$this->createMock(Delivery::class), $this->createMock(Delivery::class)];
        $paginator = $this->createMock(PaginationInterface::class);
        $paginator->method('getIterator')->willReturn(new \ArrayIterator($deliveries));
        $this->repository->method('findAll')->willReturn($paginator);

        $response = $this->controller->getDeliveries();
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($deliveries, $response->getContent());
    }

    public function testGetDelivery(): void
    {
        $delivery = $this->createMock(Delivery::class);
        $this->repository->method('find')->with(1)->willReturn($delivery);

        $response = $this->controller->getDelivery(1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($delivery, $response->getContent());
    }

    public function testGetDeliveryNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);
        $this->repository->method('find')->with(1)->willReturn(null);

        $this->controller->getDelivery(1);
    }

    public function testCreateDelivery(): void
    {
        $delivery = $this->createMock(Delivery::class);
        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('prepare')->with('INSERT INTO deliveries (name, description) VALUES (:name, :description)')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('prepare')->with('SELECT LAST_INSERT_ID()')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('commit')->willReturn(null);
        $this->repository->method('save')->with($delivery)->willReturn($delivery);

        $request = new Request();
        $request->request->set('name', 'Test Delivery');
        $request->request->set('description', 'This is a test delivery');

        $response = $this->controller->createDelivery($request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals($delivery, $response->getContent());
    }

    public function testUpdateDelivery(): void
    {
        $delivery = $this->createMock(Delivery::class);
        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('prepare')->with('UPDATE deliveries SET name = :name, description = :description WHERE id = :id')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('commit')->willReturn(null);
        $this->repository->method('find')->with(1)->willReturn($delivery);
        $this->repository->method('save')->with($delivery)->willReturn($delivery);

        $request = new Request();
        $request->request->set('name', 'Test Delivery Updated');
        $request->request->set('description', 'This is a test delivery updated');

        $response = $this->controller->updateDelivery(1, $request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($delivery, $response->getContent());
    }

    public function testDeleteDelivery(): void
    {
        $delivery = $this->createMock(Delivery::class);
        $this->pdo->method('prepare')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('prepare')->with('DELETE FROM deliveries WHERE id = :id')->willReturn($this->createMock('PDOStatement'));
        $this->pdo->method('commit')->willReturn(null);
        $this->repository->method('find')->with(1)->willReturn($delivery);

        $response = $this->controller->deleteDelivery(1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test suite covers the following scenarios:

*   `testGetDeliveries`: Tests the `getDeliveries` method to ensure it returns a list of deliveries.
*   `testGetDelivery`: Tests the `getDelivery` method to ensure it returns a single delivery by ID.
*   `testGetDeliveryNotFound`: Tests the `getDelivery` method to ensure it throws a `NotFoundHttpException` when the delivery is not found.
*   `testCreateDelivery`: Tests the `createDelivery` method to ensure it creates a new delivery and returns it.
*   `testUpdateDelivery`: Tests the `updateDelivery` method to ensure it updates an existing delivery and returns it.
*   `testDeleteDelivery`: Tests the `deleteDelivery` method to ensure it deletes a delivery and returns a 204 status code.