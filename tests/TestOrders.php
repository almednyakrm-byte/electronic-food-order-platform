<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\OrdersController;
use App\Repository\OrdersRepository;
use App\Entity\Order;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\RouterInterface;

class TestOrders extends TestCase
{
    private $ordersController;
    private $ordersRepository;
    private $entityManager;
    private $router;
    private $request;

    protected function setUp(): void
    {
        $this->ordersRepository = $this->createMock(OrdersRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->request = $this->createMock(Request::class);

        $this->ordersController = new OrdersController(
            $this->ordersRepository,
            $this->entityManager,
            $this->router
        );
    }

    public function testGetOrders(): void
    {
        $orders = [
            new Order(),
            new Order(),
        ];

        $this->ordersRepository->expects($this->once())
            ->method('findAll')
            ->willReturn($orders);

        $response = $this->ordersController->getOrders($this->request);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($orders), $response->getContent());
    }

    public function testGetOrder(): void
    {
        $order = new Order();

        $this->ordersRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($order);

        $response = $this->ordersController->getOrder($this->request, 1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($order), $response->getContent());
    }

    public function testGetOrderNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->ordersRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->ordersController->getOrder($this->request, 1);
    }

    public function testCreateOrder(): void
    {
        $order = new Order();
        $order->setCustomerName('John Doe');
        $order->setOrderDate('2022-01-01');

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($order);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->ordersController->createOrder($this->request);

        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($order), $response->getContent());
    }

    public function testUpdateOrder(): void
    {
        $order = new Order();
        $order->setCustomerName('John Doe');
        $order->setOrderDate('2022-01-01');

        $this->ordersRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($order);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($order);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->ordersController->updateOrder($this->request, 1);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($order), $response->getContent());
    }

    public function testUpdateOrderNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->ordersRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->ordersController->updateOrder($this->request, 1);
    }

    public function testDeleteOrder(): void
    {
        $order = new Order();

        $this->ordersRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($order);

        $this->entityManager->expects($this->once())
            ->method('remove')
            ->with($order);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->ordersController->deleteOrder($this->request, 1);

        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }

    public function testDeleteOrderNotFound(): void
    {
        $this->expectException(NotFoundHttpException::class);

        $this->ordersRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn(null);

        $this->ordersController->deleteOrder($this->request, 1);
    }
}


This test file covers the following scenarios:

- `testGetOrders`: Verifies that the `getOrders` method returns a list of all orders.
- `testGetOrder`: Verifies that the `getOrder` method returns a single order by ID.
- `testGetOrderNotFound`: Verifies that the `getOrder` method throws a `NotFoundHttpException` when the order is not found.
- `testCreateOrder`: Verifies that the `createOrder` method creates a new order and returns it.
- `testUpdateOrder`: Verifies that the `updateOrder` method updates an existing order and returns it.
- `testUpdateOrderNotFound`: Verifies that the `updateOrder` method throws a `NotFoundHttpException` when the order is not found.
- `testDeleteOrder`: Verifies that the `deleteOrder` method deletes an existing order.
- `testDeleteOrderNotFound`: Verifies that the `deleteOrder` method throws a `NotFoundHttpException` when the order is not found.