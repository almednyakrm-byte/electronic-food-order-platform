<?php

namespace App\Tests\Controller;

use App\Controller\RestaurantsController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class TestRestaurants extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new RestaurantsController($this->pdoMock);
    }

    public function testGetRestaurants()
    {
        $expectedResponse = ['restaurants' => ['restaurant1', 'restaurant2']];
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM restaurants')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('fetch')
            ->willReturnOnConsecutiveCalls(['restaurant1'], ['restaurant2']);
        $response = $this->controller->getRestaurants();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPostRestaurant()
    {
        $expectedResponse = ['message' => 'Restaurant created successfully'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO restaurants (name) VALUES (:name)')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['name' => 'New Restaurant']);
        $response = $this->controller->postRestaurant('New Restaurant');
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPutRestaurant()
    {
        $expectedResponse = ['message' => 'Restaurant updated successfully'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE restaurants SET name = :name WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['name' => 'Updated Restaurant', 'id' => 1]);
        $response = $this->controller->putRestaurant(1, 'Updated Restaurant');
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteRestaurant()
    {
        $expectedResponse = ['message' => 'Restaurant deleted successfully'];
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM restaurants WHERE id = :id')
            ->willReturn($this->createMock(PDOStatement::class));
        $this->pdoMock->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);
        $response = $this->controller->deleteRestaurant(1);
        $this->assertEquals($expectedResponse, $response);
    }
}


This test file includes tests for the following CRUD operations:

- `testGetRestaurants`: Tests the GET request to retrieve all restaurants.
- `testPostRestaurant`: Tests the POST request to create a new restaurant.
- `testPutRestaurant`: Tests the PUT request to update an existing restaurant.
- `testDeleteRestaurant`: Tests the DELETE request to delete a restaurant.

Each test method uses the `createMock` method to create a mock PDO object, which is then used to simulate the database interactions. The `expects` method is used to specify the expected behavior of the mock PDO object, and the `willReturn` method is used to specify the expected result of the database interaction.