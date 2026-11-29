<?php

namespace Greenter\Sunat\GRE\Test\Api;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

abstract class ApiTestCase extends TestCase
{
    /**
     * @var array<int, array{request: RequestInterface}>
     */
    protected $history = [];

    /**
     * @param array<int, mixed> $queue Responses or exceptions returned in order.
     */
    protected function createClient(array $queue): Client
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler($queue));
        $stack->push(Middleware::history($this->history));

        return new Client(['handler' => $stack]);
    }

    /**
     * @param mixed $body
     */
    protected function jsonResponse(int $status, $body): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], json_encode($body));
    }

    protected function lastRequest(): RequestInterface
    {
        $this->assertNotEmpty($this->history, 'No request was sent.');

        return $this->history[count($this->history) - 1]['request'];
    }
}
