<?php declare(strict_types=1);

namespace Hval\Nexi\Tests\Unit\Model\Response;

use Hval\Nexi\Enum\Channel;
use Hval\Nexi\Enum\OperationResult;
use Hval\Nexi\Enum\OperationType;
use Hval\Nexi\Model\Response\OperationDetails;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(OperationDetails::class)]
class OperationDetailsTest extends TestCase
{
    public function testFromArrayPopulatesAllFields(): void
    {
        $details = OperationDetails::fromArray([
            'orderId' => 'ORD-001',
            'operationId' => 'OP-001',
            'channel' => 'ECOMMERCE',
            'operationType' => 'AUTHORIZATION',
            'operationResult' => 'AUTHORIZED',
            'operationTime' => '2024-01-01T12:00:00.000Z',
            'paymentMethod' => 'CARD',
            'paymentCircuit' => 'VISA',
            'paymentInstrumentInfo' => '************1234',
            'paymentEndToEndId' => 'E2E-001',
            'cancelledOperationId' => null,
            'operationAmount' => '1000',
            'operationCurrency' => 'EUR',
            'paymentLinkId' => null,
            'warnings' => [['code' => 'W01', 'description' => 'test']],
            'customerInfo' => ['cardHolderName' => 'Mario Rossi'],
            'additionalData' => ['authorizationCode' => 'ABC123', 'terminalId' => 'TERM-001'],
        ]);

        $this->assertSame('ORD-001', $details->orderId);
        $this->assertSame('OP-001', $details->operationId);
        $this->assertSame(Channel::Ecommerce, $details->channel);
        $this->assertSame('ECOMMERCE', $details->rawChannel);
        $this->assertSame(OperationType::Authorization, $details->operationType);
        $this->assertSame('AUTHORIZATION', $details->rawOperationType);
        $this->assertSame(OperationResult::Authorized, $details->operationResult);
        $this->assertSame('AUTHORIZED', $details->rawOperationResult);
        $this->assertSame('2024-01-01T12:00:00.000Z', $details->operationTime);
        $this->assertSame('CARD', $details->paymentMethod);
        $this->assertSame('VISA', $details->paymentCircuit);
        $this->assertSame('************1234', $details->paymentInstrumentInfo);
        $this->assertSame('E2E-001', $details->paymentEndToEndId);
        $this->assertNull($details->cancelledOperationId);
        $this->assertSame('1000', $details->operationAmount);
        $this->assertSame('EUR', $details->operationCurrency);
        $this->assertNull($details->paymentLinkId);
        $this->assertSame('TERM-001', $details->terminalId);
        $this->assertSame([['code' => 'W01', 'description' => 'test']], $details->warnings);
        $this->assertSame(['cardHolderName' => 'Mario Rossi'], $details->customerInfo);
        $this->assertSame(['authorizationCode' => 'ABC123', 'terminalId' => 'TERM-001'], $details->additionalData);
    }

    public function testFromArrayKeepsUnknownEnumValuesAsRawStrings(): void
    {
        $details = OperationDetails::fromArray([
            'channel' => 'KIOSK',
            'operationType' => 'TOP_UP',
            'operationResult' => 'ON_HOLD',
        ]);

        $this->assertNull($details->channel);
        $this->assertSame('KIOSK', $details->rawChannel);
        $this->assertNull($details->operationType);
        $this->assertSame('TOP_UP', $details->rawOperationType);
        $this->assertNull($details->operationResult);
        $this->assertSame('ON_HOLD', $details->rawOperationResult);
    }

    public function testFromArrayReadsTerminalIdOnlyFromAdditionalData(): void
    {
        $details = OperationDetails::fromArray([
            'terminalId' => 'TERM-ROOT',
            'additionalData' => ['authCode' => '824664', 'terminalId' => '10000105'],
        ]);

        $this->assertSame('10000105', $details->terminalId);
    }

    public function testFromArrayConvertsNumbersAndIgnoresOtherTypes(): void
    {
        $details = OperationDetails::fromArray([
            'operationAmount' => 1000,
            'orderId' => ['ORD-001'],
            'channel' => 5,
            'warnings' => 'none',
            'customerInfo' => 'Mario Rossi',
        ]);

        $this->assertSame('1000', $details->operationAmount);
        $this->assertNull($details->orderId);
        $this->assertNull($details->channel);
        $this->assertSame('5', $details->rawChannel);
        $this->assertSame([], $details->warnings);
        $this->assertSame([], $details->customerInfo);
    }

    public function testFromArrayWithMissingFieldsReturnsNulls(): void
    {
        $details = OperationDetails::fromArray([]);

        $this->assertNull($details->orderId);
        $this->assertNull($details->operationId);
        $this->assertNull($details->channel);
        $this->assertNull($details->rawChannel);
        $this->assertNull($details->operationType);
        $this->assertNull($details->rawOperationType);
        $this->assertNull($details->operationResult);
        $this->assertNull($details->rawOperationResult);
        $this->assertNull($details->operationTime);
        $this->assertNull($details->paymentMethod);
        $this->assertNull($details->paymentCircuit);
        $this->assertNull($details->paymentInstrumentInfo);
        $this->assertNull($details->paymentEndToEndId);
        $this->assertNull($details->cancelledOperationId);
        $this->assertNull($details->operationAmount);
        $this->assertNull($details->operationCurrency);
        $this->assertNull($details->paymentLinkId);
        $this->assertNull($details->terminalId);
        $this->assertSame([], $details->warnings);
        $this->assertSame([], $details->customerInfo);
        $this->assertSame([], $details->additionalData);
    }
}
