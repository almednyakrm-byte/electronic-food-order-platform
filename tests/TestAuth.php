<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;

class TestAuth extends TestCase
{
    private $auth;
    private $user;
    private $dbConnectionMock;

    protected function setUp(): void
    {
        $this->auth = new Auth();
        $this->user = new User();
        $this->dbConnectionMock = $this->createMock('PDO');
        $this->auth->setDbConnection($this->dbConnectionMock);
    }

    public function testLoginSuccess()
    {
        // Mock database connection to return user data
        $this->dbConnectionMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = :email AND password = :password')
            ->willReturn($this->createMock('PDOStatement'));
        $this->dbConnectionMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = :email')
            ->willReturn($this->createMock('PDOStatement'));

        $this->dbConnectionMock->expects($this->once())
            ->method('execute')
            ->with(['email' => 'test@example.com', 'password' => 'password'])
            ->willReturn(true);

        $this->dbConnectionMock->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'email' => 'test@example.com', 'password' => 'password']);

        $this->auth->login('test@example.com', 'password');
        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testLoginFailure()
    {
        // Mock database connection to return null
        $this->dbConnectionMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = :email AND password = :password')
            ->willReturn($this->createMock('PDOStatement'));
        $this->dbConnectionMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = :email')
            ->willReturn($this->createMock('PDOStatement'));

        $this->dbConnectionMock->expects($this->once())
            ->method('execute')
            ->with(['email' => 'test@example.com', 'password' => 'password'])
            ->willReturn(false);

        $this->auth->login('test@example.com', 'password');
        $this->assertFalse($this->auth->isLoggedIn());
    }

    public function testRegisterSuccess()
    {
        // Mock database connection to insert user data
        $this->dbConnectionMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (email, password) VALUES (:email, :password)')
            ->willReturn($this->createMock('PDOStatement'));
        $this->dbConnectionMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = :email')
            ->willReturn($this->createMock('PDOStatement'));

        $this->dbConnectionMock->expects($this->once())
            ->method('execute')
            ->with(['email' => 'test@example.com', 'password' => 'password'])
            ->willReturn(true);

        $this->auth->register('test@example.com', 'password');
        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        // Mock database connection to return false
        $this->dbConnectionMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO users (email, password) VALUES (:email, :password)')
            ->willReturn($this->createMock('PDOStatement'));
        $this->dbConnectionMock->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM users WHERE email = :email')
            ->willReturn($this->createMock('PDOStatement'));

        $this->dbConnectionMock->expects($this->once())
            ->method('execute')
            ->with(['email' => 'test@example.com', 'password' => 'password'])
            ->willReturn(false);

        $this->auth->register('test@example.com', 'password');
        $this->assertFalse($this->auth->isLoggedIn());
    }
}


This test file covers the following scenarios:

1.  **Login Success**: Tests that the `login` method successfully logs in a user when the email and password match a user in the database.
2.  **Login Failure**: Tests that the `login` method fails to log in a user when the email and password do not match a user in the database.
3.  **Register Success**: Tests that the `register` method successfully registers a new user when the email and password are valid and the user is inserted into the database.
4.  **Register Failure**: Tests that the `register` method fails to register a new user when the email and password are invalid or the user cannot be inserted into the database.

Each test case uses a mock database connection to simulate the behavior of the database. The `createMock` method is used to create a mock object for the PDO class, and the `expects` method is used to specify the expected behavior of the mock object. The `willReturn` method is used to specify the return value of the mock object.