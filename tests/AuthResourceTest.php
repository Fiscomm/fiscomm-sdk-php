<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Tests;

use Fiscomm\Sdk\FiscommClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class AuthResourceTest extends TestCase
{
    private function getClient(array $responses): FiscommClient
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        return new FiscommClient('test-key', 'https://api.fiscomm.rs', $handlerStack);
    }

    public function testVerifyToken(): void
    {
        $client = $this->getClient([
            new Response(200, ['Content-Type' => 'application/json'], json_encode(['isValid' => true]))
        ]);

        $result = $client->auth()->verifyToken();

        $this->assertTrue($result['isValid']);
    }
}
