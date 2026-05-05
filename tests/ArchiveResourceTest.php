<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Tests;

use Fiscomm\Sdk\FiscommClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class ArchiveResourceTest extends TestCase
{
    private function getClient(array $responses): FiscommClient
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        return new FiscommClient('test-key', 'https://api.fiscomm.rs', $handlerStack);
    }

    public function testListReceipts(): void
    {
        $responseData = [
            'page' => 1,
            'limit' => 10,
            'total' => 100,
            'data' => [
                ['invoiceNumber' => 'INV-1']
            ]
        ];

        $client = $this->getClient([
            new Response(200, ['Content-Type' => 'application/json'], json_encode($responseData))
        ]);

        $result = $client->archive()->listReceipts(['page' => 1]);

        $this->assertEquals(100, $result['total']);
        $this->assertCount(1, $result['data']);
    }

    public function testGetReceipt(): void
    {
        $client = $this->getClient([
            new Response(200, ['Content-Type' => 'application/json'], json_encode(['invoiceNumber' => 'INV-1']))
        ]);

        $result = $client->archive()->getReceipt('INV-1');

        $this->assertEquals('INV-1', $result['invoiceNumber']);
    }

}
