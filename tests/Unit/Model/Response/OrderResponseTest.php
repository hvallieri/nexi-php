<?php declare(strict_types=1);

namespace Hval\Nexi\Tests\Unit\Model\Response;

use Hval\Nexi\Enum\OperationResult;
use Hval\Nexi\Enum\OperationType;
use Hval\Nexi\Model\Response\OrderResponse;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(OrderResponse::class)]
class OrderResponseTest extends TestCase
{
    /** @return array<string, mixed> */
    private function makeData(string $orderId, string $operationResult): array
    {
        return [
            'orderStatus' => [
                'order' => [
                    'orderId' => $orderId,
                ],
                'authorizedAmount' => '1000',
                'capturedAmount' => '0',
                'lastOperationType' => 'AUTHORIZATION',
                'lastOperationTime' => '2024-01-01T12:00:00.000Z',
            ],
            'operations' => [
                [
                    'operationId' => 'OP-001',
                    'operationType' => 'AUTHORIZATION',
                    'operationResult' => $operationResult,
                    'operationTime' => '2024-01-01T12:00:00.000Z',
                ],
            ],
        ];
    }

    public function testFromArray(): void
    {
        $data = $this->makeData('ORD-001', 'AUTHORIZED');

        $response = OrderResponse::fromArray($data);

        $this->assertSame('ORD-001', $response->orderId);
        $this->assertSame(OperationResult::Authorized, $response->lastOperationResult);
        $this->assertSame('AUTHORIZED', $response->rawLastOperationResult);
        $this->assertSame('1000', $response->authorizedAmount);
        $this->assertSame('0', $response->capturedAmount);
        $this->assertSame(OperationType::Authorization, $response->lastOperationType);
        $this->assertSame('AUTHORIZATION', $response->rawLastOperationType);
        $this->assertSame('2024-01-01T12:00:00.000Z', $response->lastOperationTime);
        $this->assertCount(1, $response->operations);
        $this->assertSame($data, $response->raw);
    }

    public function testIsAuthorizedWithAuthorizedOperationResult(): void
    {
        $response = OrderResponse::fromArray($this->makeData('X', 'AUTHORIZED'));

        $this->assertTrue($response->isAuthorized());
    }

    public function testIsAuthorizedReturnsFalseForExecuted(): void
    {
        $response = OrderResponse::fromArray($this->makeData('X', 'EXECUTED'));

        $this->assertFalse($response->isAuthorized());
    }

    public function testIsExecutedWithExecutedOperationResult(): void
    {
        $response = OrderResponse::fromArray($this->makeData('X', 'EXECUTED'));

        $this->assertTrue($response->isExecuted());
    }

    public function testIsExecutedReturnsFalseForAuthorized(): void
    {
        $response = OrderResponse::fromArray($this->makeData('X', 'AUTHORIZED'));

        $this->assertFalse($response->isExecuted());
    }

    public function testIsAuthorizedWithDeclinedOperationResult(): void
    {
        $response = OrderResponse::fromArray($this->makeData('X', 'DECLINED'));

        $this->assertFalse($response->isAuthorized());
    }

    public function testIsAuthorizedWithPendingOperationResult(): void
    {
        $response = OrderResponse::fromArray($this->makeData('X', 'PENDING'));

        $this->assertFalse($response->isAuthorized());
    }

    public function testIsAuthorizedWithCanceledOperationResult(): void
    {
        $response = OrderResponse::fromArray($this->makeData('X', 'CANCELED'));

        $this->assertFalse($response->isAuthorized());
    }

    public function testFromArrayWithMissingFieldsReturnsNulls(): void
    {
        $response = OrderResponse::fromArray([]);

        $this->assertNull($response->orderId);
        $this->assertNull($response->lastOperationResult);
        $this->assertNull($response->authorizedAmount);
        $this->assertNull($response->capturedAmount);
        $this->assertNull($response->lastOperationType);
        $this->assertNull($response->lastOperationTime);
        $this->assertSame([], $response->operations);
        $this->assertFalse($response->isAuthorized());
    }

    public function testFromArrayKeepsUnknownEnumValuesAsRawStrings(): void
    {
        $response = OrderResponse::fromArray([
            'orderStatus' => ['lastOperationType' => 'TOP_UP'],
            'operations' => [['operationResult' => 'ON_HOLD']],
        ]);

        $this->assertNull($response->lastOperationType);
        $this->assertSame('TOP_UP', $response->rawLastOperationType);
        $this->assertNull($response->lastOperationResult);
        $this->assertSame('ON_HOLD', $response->rawLastOperationResult);
        $this->assertFalse($response->isAuthorized());
        $this->assertFalse($response->isExecuted());
    }

    public function testFromArraySkipsOperationsThatAreNotObjects(): void
    {
        $response = OrderResponse::fromArray([
            'orderStatus' => ['order' => ['orderId' => 'ORD-001'], 'authorizedAmount' => 1000],
            'operations' => [['operationResult' => 'EXECUTED'], 'text', null],
        ]);

        $this->assertSame('1000', $response->authorizedAmount);
        $this->assertCount(1, $response->operations);
        $this->assertTrue($response->isExecuted());
    }

    public function testLastOperationResultIsNullWhenOperationsIsEmpty(): void
    {
        $data = [
            'orderStatus' => [
                'order' => [
                    'orderId' => 'ORD-001',
                ],
            ],
            'operations' => [],
        ];

        $response = OrderResponse::fromArray($data);

        $this->assertNull($response->lastOperationResult);
        $this->assertSame([], $response->operations);
    }

    public function testIsExecutedReturnsFalseForDeclined(): void
    {
        $response = OrderResponse::fromArray($this->makeData('X', 'DECLINED'));

        $this->assertFalse($response->isExecuted());
    }

    public function testIsExecutedReturnsFalseForCanceled(): void
    {
        $response = OrderResponse::fromArray($this->makeData('X', 'CANCELED'));

        $this->assertFalse($response->isExecuted());
    }

    public function testLastOperationDeterminesLastOperationResult(): void
    {
        $data = [
            'orderStatus' => [
                'order' => [
                    'orderId' => 'ORD-001',
                ],
            ],
            'operations' => [
                ['operationType' => 'AUTHORIZATION', 'operationResult' => 'EXECUTED'],
                ['operationType' => 'REFUND', 'operationResult' => 'EXECUTED'],
                ['operationType' => 'REFUND', 'operationResult' => 'REFUNDED'],
            ],
        ];

        $response = OrderResponse::fromArray($data);

        $this->assertSame(OperationResult::Refunded, $response->lastOperationResult);
        $this->assertFalse($response->isExecuted());
        $this->assertCount(3, $response->operations);
    }

    public function testOrderStatusPresentButOrderKeyMissingReturnsNulls(): void
    {
        $response = OrderResponse::fromArray(['orderStatus' => ['warnings' => []]]);

        $this->assertNull($response->orderId);
        $this->assertNull($response->lastOperationResult);
        $this->assertSame([], $response->operations);
    }

    public function testRawPreservesAllFields(): void
    {
        $data = $this->makeData('ORD-001', 'AUTHORIZED');
        $response = OrderResponse::fromArray($data);

        $this->assertSame($data, $response->raw);
    }
}
