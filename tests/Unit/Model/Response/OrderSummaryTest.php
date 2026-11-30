<?php declare(strict_types=1);

namespace Hval\Nexi\Tests\Unit\Model\Response;

use Hval\Nexi\Enum\OperationType;
use Hval\Nexi\Model\Response\OrderSummary;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(OrderSummary::class)]
class OrderSummaryTest extends TestCase
{
    public function testFromArrayReadsOrderFieldsFromNestedOrder(): void
    {
        $summary = OrderSummary::fromArray([
            'authorizedAmount' => '1000',
            'capturedAmount' => '1000',
            'lastOperationTime' => '2026-11-25 16:29:06.739',
            'lastOperationType' => 'AUTHORIZATION',
            'order' => [
                'amount' => '1000',
                'currency' => 'EUR',
                'customField' => 'promo2024',
                'customerId' => 'CUST-001',
                'description' => 'Ordine test',
                'installments' => [],
                'orderId' => 'ORD-001',
                'termsAndConditionsIds' => ['uuid-1111', 'uuid-2222'],
                'transactionSummary' => [],
            ],
        ]);

        $this->assertSame('ORD-001', $summary->orderId);
        $this->assertSame('1000', $summary->amount);
        $this->assertSame('EUR', $summary->currency);
        $this->assertSame('CUST-001', $summary->customerId);
        $this->assertSame('Ordine test', $summary->description);
        $this->assertSame('promo2024', $summary->customField);
        $this->assertSame('1000', $summary->authorizedAmount);
        $this->assertSame('1000', $summary->capturedAmount);
        $this->assertSame(OperationType::Authorization, $summary->lastOperationType);
        $this->assertSame('AUTHORIZATION', $summary->rawLastOperationType);
        $this->assertSame('2026-11-25 16:29:06.739', $summary->lastOperationTime);
        $this->assertSame(['uuid-1111', 'uuid-2222'], $summary->termsAndConditionsIds);
    }

    public function testFromArrayIgnoresOrderFieldsAtRoot(): void
    {
        $summary = OrderSummary::fromArray([
            'orderId' => 'ORD-001',
            'amount' => '1000',
            'termsAndConditionsIds' => ['uuid-1111'],
        ]);

        $this->assertNull($summary->orderId);
        $this->assertNull($summary->amount);
        $this->assertNull($summary->termsAndConditionsIds);
    }

    public function testFromArrayKeepsUnknownLastOperationTypeAsRawString(): void
    {
        $summary = OrderSummary::fromArray(['lastOperationType' => 'TOP_UP']);

        $this->assertNull($summary->lastOperationType);
        $this->assertSame('TOP_UP', $summary->rawLastOperationType);
    }

    public function testFromArrayWithMissingFieldsReturnsNulls(): void
    {
        $summary = OrderSummary::fromArray([]);

        $this->assertNull($summary->orderId);
        $this->assertNull($summary->amount);
        $this->assertNull($summary->currency);
        $this->assertNull($summary->customerId);
        $this->assertNull($summary->description);
        $this->assertNull($summary->customField);
        $this->assertNull($summary->authorizedAmount);
        $this->assertNull($summary->capturedAmount);
        $this->assertNull($summary->lastOperationType);
        $this->assertNull($summary->rawLastOperationType);
        $this->assertNull($summary->lastOperationTime);
        $this->assertNull($summary->termsAndConditionsIds);
    }

    public function testFromArrayCastsIntegerAmountToString(): void
    {
        $summary = OrderSummary::fromArray(['order' => ['amount' => 1000]]);

        $this->assertSame('1000', $summary->amount);
    }
}
