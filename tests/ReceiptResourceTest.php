<?php

declare(strict_types=1);

namespace Fiscomm\Sdk\Tests;

use Fiscomm\Sdk\DTOs\CreateReceiptRequestDto;
use Fiscomm\Sdk\DTOs\ItemDto;
use Fiscomm\Sdk\DTOs\PaymentDto;
use Fiscomm\Sdk\DTOs\RefundReceiptRequestDto;
use Fiscomm\Sdk\Enums\InvoiceType;
use Fiscomm\Sdk\Enums\TransactionType;
use Fiscomm\Sdk\Exceptions\FiscommApiException;
use Fiscomm\Sdk\FiscommClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

class ReceiptResourceTest extends TestCase
{
    private function getClient(array $responses): FiscommClient
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        return new FiscommClient('test-key', 'https://api.fiscomm.rs', $handlerStack);
    }

    public function testCreateReceiptSuccess(): void
    {
        $responseData = [
            'correlationId' => 'test-correlation-id',
            'receipt' => [
                'invoiceNumber' => 'INV-123',
                'totalAmount' => 100.0,
            ]
        ];

        $client = $this->getClient([
            new Response(201, ['Content-Type' => 'application/json'], json_encode($responseData))
        ]);

        $dto = new CreateReceiptRequestDto(
            orderNumber: 'ORD-1',
            buyerId: 'BUY-1',
            items: [new ItemDto('Item 1', '123', 1, 100, 100, ['A'])],
            metaFields: [],
            payments: [new PaymentDto('Cash', 100)]
        );

        $result = $client->receipts()->create(InvoiceType::Normal, TransactionType::Sale, $dto);

        $this->assertEquals('test-correlation-id', $result['correlationId']);
        $this->assertEquals('INV-123', $result['receipt']['invoiceNumber']);
    }

    public function testCreateReceiptUnauthorized(): void
    {
        $client = $this->getClient([
            new Response(401, ['Content-Type' => 'application/json'], json_encode(['message' => 'Unauthorized']))
        ]);

        $dto = new CreateReceiptRequestDto(
            orderNumber: 'ORD-1',
            buyerId: 'BUY-1',
            items: [new ItemDto('Item 1', '123', 1, 100, 100, ['A'])],
            metaFields: [],
            payments: [new PaymentDto('Cash', 100)]
        );

        $this->expectException(FiscommApiException::class);
        $this->expectExceptionCode(401);

        $client->receipts()->create(InvoiceType::Normal, TransactionType::Sale, $dto);
    }

    public function testGetTaxRates(): void
    {
        $client = $this->getClient([
            new Response(200, ['Content-Type' => 'application/json'], json_encode([['label' => 'A', 'rate' => 20]]))
        ]);

        $result = $client->receipts()->getTaxRates(1);

        $this->assertIsArray($result);
        $this->assertCount(1, $result);
        $this->assertEquals('A', $result[0]['label']);
    }

    public function testCreateDraft(): void
    {
        $client = $this->getClient([
            new Response(201, ['Content-Type' => 'application/json'], json_encode(['id' => 123, 'message' => 'Draft created']))
        ]);

        $dto = new \Fiscomm\Sdk\DTOs\CreateReceiptDraftRequestDto(
            orderNumber: 'ORD-1',
            buyerId: 'BUY-1',
            items: [],
            metaFields: [],
            draftName: 'My Draft'
        );

        $result = $client->receipts()->createDraft($dto);

        $this->assertEquals(123, $result['id']);
    }

    public function testFullRefundSuccess(): void
    {
        $responseData = [
            'correlationId' => 'test-refund-id',
            'receipt' => [
                'invoiceNumber' => 'INV-123-REFUND',
                'transactionType' => 'refund',
            ]
        ];

        $client = $this->getClient([
            new Response(201, ['Content-Type' => 'application/json'], json_encode($responseData))
        ]);

        $payload = new RefundReceiptRequestDto(buyerId: '10:123456789');
        $result = $client->receipts()->fullRefund('INV-123', $payload);

        $this->assertEquals('test-refund-id', $result['correlationId']);
        $this->assertEquals('INV-123-REFUND', $result['receipt']['invoiceNumber']);
        $this->assertEquals('refund', $result['receipt']['transactionType']);
    }

    public function testRefundAliasCallsFullRefund(): void
    {
        $responseData = [
            'correlationId' => 'test-refund-id',
            'receipt' => [
                'invoiceNumber' => 'INV-123-REFUND',
                'transactionType' => 'refund',
            ]
        ];

        $client = $this->getClient([
            new Response(201, ['Content-Type' => 'application/json'], json_encode($responseData))
        ]);

        $result = $client->receipts()->refund('INV-123', ['buyerId' => '10:123456789']);

        $this->assertEquals('test-refund-id', $result['correlationId']);
        $this->assertEquals('INV-123-REFUND', $result['receipt']['invoiceNumber']);
    }
}
