<?php declare(strict_types=1);

namespace Hval\Nexi\Tests\Unit\Model\Response;

use Hval\Nexi\Model\Response\OperationResponse;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(OperationResponse::class)]
class OperationResponseTest extends TestCase
{
    public function testFromArray(): void
    {
        $data = [
            'operationId' => 'OP-999',
            'operationTime' => '2024-01-01T12:00:00.001Z',
        ];

        $response = OperationResponse::fromArray($data);

        $this->assertSame('OP-999', $response->operationId);
        $this->assertSame('2024-01-01T12:00:00.001Z', $response->operationTime);
        $this->assertSame($data, $response->raw);
    }

    public function testFromArrayWithMissingFieldsReturnsNulls(): void
    {
        $response = OperationResponse::fromArray([]);

        $this->assertNull($response->operationId);
        $this->assertNull($response->operationTime);
    }

    public function testRawPreservesAllFields(): void
    {
        $data = ['operationId' => 'OP-1', 'operationTime' => '2024-01-01T12:00:00.001Z', 'extra' => 'value'];
        $response = OperationResponse::fromArray($data);

        $this->assertSame($data, $response->raw);
    }
}
