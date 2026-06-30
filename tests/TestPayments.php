<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\PaymentsController;
use App\Repository\PaymentsRepository;
use App\Service\PaymentsService;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestPayments extends TestCase
{
    private $controller;
    private $repository;
    private $service;
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->repository = $this->createMock(PaymentsRepository::class);
        $this->service = $this->createMock(PaymentsService::class);
        $this->controller = new PaymentsController($this->repository, $this->service);
    }

    public function testGetPayments()
    {
        $this->repository->expects($this->once())
            ->method('getAllPayments')
            ->willReturn([
                ['id' => 1, 'amount' => 100],
                ['id' => 2, 'amount' => 200],
            ]);

        $response = $this->controller->getPayments();

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(json_encode([
            ['id' => 1, 'amount' => 100],
            ['id' => 2, 'amount' => 200],
        ]), $response->getBody()->getContents());
    }

    public function testCreatePayment()
    {
        $this->service->expects($this->once())
            ->method('createPayment')
            ->with(['amount' => 500])
            ->willReturn(['id' => 3, 'amount' => 500]);

        $response = $this->controller->createPayment(['amount' => 500]);

        $this->assertEquals(201, $response->getStatusCode());
        $this->assertEquals(json_encode(['id' => 3, 'amount' => 500]), $response->getBody()->getContents());
    }

    public function testUpdatePayment()
    {
        $this->service->expects($this->once())
            ->method('updatePayment')
            ->with(1, ['amount' => 600])
            ->willReturn(['id' => 1, 'amount' => 600]);

        $response = $this->controller->updatePayment(1, ['amount' => 600]);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(json_encode(['id' => 1, 'amount' => 600]), $response->getBody()->getContents());
    }

    public function testDeletePayment()
    {
        $this->repository->expects($this->once())
            ->method('deletePayment')
            ->with(1);

        $response = $this->controller->deletePayment(1);

        $this->assertEquals(204, $response->getStatusCode());
    }
}



// PaymentsController.php

namespace App\Controller;

use App\Repository\PaymentsRepository;
use App\Service\PaymentsService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class PaymentsController
{
    private $repository;
    private $service;

    public function __construct(PaymentsRepository $repository, PaymentsService $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function getPayments(Request $request)
    {
        $payments = $this->repository->getAllPayments();
        return new JsonResponse($payments);
    }

    public function createPayment(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $payment = $this->service->createPayment($data);
        return new JsonResponse($payment, 201);
    }

    public function updatePayment(Request $request, int $id)
    {
        $data = json_decode($request->getContent(), true);
        $payment = $this->service->updatePayment($id, $data);
        return new JsonResponse($payment);
    }

    public function deletePayment(Request $request, int $id)
    {
        $this->repository->deletePayment($id);
        return new Response('', 204);
    }
}