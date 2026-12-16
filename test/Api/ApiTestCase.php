<?php

declare(strict_types=1);

namespace Greenter\Sunat\GRE\Test\Api;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

abstract class ApiTestCase extends TestCase
{
    private ?MockHandler $mockHandler = null;

    /**
     * @param array<int, ResponseInterface|\Throwable> $queue Respuestas o excepciones, en orden.
     */
    protected function createClient(array $queue): Client
    {
        $this->mockHandler = new MockHandler($queue);

        return new Client(['handler' => HandlerStack::create($this->mockHandler)]);
    }

    protected function jsonResponse(int $status, mixed $body): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], (string) json_encode($body));
    }

    protected function lastRequest(): RequestInterface
    {
        $request = $this->mockHandler?->getLastRequest();
        $this->assertInstanceOf(RequestInterface::class, $request, 'No request was sent.');

        return $request;
    }
}
