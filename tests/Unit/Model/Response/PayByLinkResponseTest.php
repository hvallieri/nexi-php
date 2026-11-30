<?php declare(strict_types=1);

namespace Hval\Nexi\Tests\Unit\Model\Response;

use Hval\Nexi\Enum\PaymentLinkStatus;
use Hval\Nexi\Model\Response\PayByLinkResponse;
use Hval\Nexi\Model\Response\PaymentLink;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(PayByLinkResponse::class)]
#[CoversClass(PaymentLink::class)]
class PayByLinkResponseTest extends TestCase
{
    public function testFromArrayPopulatesPaymentLink(): void
    {
        $response = PayByLinkResponse::fromArray([
            'paymentLink' => [
                'linkId' => 'LINK-001',
                'amount' => '1000',
                'expirationDate' => '2024-12-31',
                'link' => 'https://pay.example.com/link/abc',
                'paidByOperationId' => null,
                'status' => 'ACTIVE',
                'securityToken' => 'tok_abc123',
            ],
        ]);

        $link = $response->paymentLink;
        $this->assertInstanceOf(PaymentLink::class, $link);
        $this->assertSame('LINK-001', $link->linkId);
        $this->assertSame('1000', $link->amount);
        $this->assertSame('2024-12-31', $link->expirationDate);
        $this->assertSame('https://pay.example.com/link/abc', $link->link);
        $this->assertNull($link->paidByOperationId);
        $this->assertSame(PaymentLinkStatus::Active, $link->status);
        $this->assertSame('ACTIVE', $link->rawStatus);
        $this->assertSame('tok_abc123', $link->securityToken);
    }

    public function testFromArrayReadsSecurityTokenFromRoot(): void
    {
        $response = PayByLinkResponse::fromArray([
            'paymentLink' => [
                'linkId' => 'LINK-001',
                'status' => 'ACTIVE',
            ],
            'securityToken' => 'tok_root',
            'warnings' => [],
        ]);

        $link = $response->paymentLink;
        $this->assertInstanceOf(PaymentLink::class, $link);
        $this->assertSame('LINK-001', $link->linkId);
        $this->assertSame('tok_root', $link->securityToken);
    }

    public function testFromArrayWithoutSecurityTokenReturnsNullToken(): void
    {
        $response = PayByLinkResponse::fromArray([
            'paymentLink' => ['linkId' => 'LINK-001'],
        ]);

        $link = $response->paymentLink;
        $this->assertInstanceOf(PaymentLink::class, $link);
        $this->assertNull($link->securityToken);
    }

    public function testFromArrayWithMissingPaymentLinkReturnsNull(): void
    {
        $this->assertNull(PayByLinkResponse::fromArray([])->paymentLink);
        $this->assertNull(PayByLinkResponse::fromArray(['paymentLink' => 'LINK-001'])->paymentLink);
    }

    public function testPaymentLinkKeepsUnknownStatusAsRawString(): void
    {
        $link = PaymentLink::fromArray(['status' => 'PAID']);

        $this->assertNull($link->status);
        $this->assertSame('PAID', $link->rawStatus);
    }

    public function testPaymentLinkFromArrayWithMissingFieldsReturnsNulls(): void
    {
        $link = PaymentLink::fromArray([]);

        $this->assertNull($link->linkId);
        $this->assertNull($link->amount);
        $this->assertNull($link->expirationDate);
        $this->assertNull($link->link);
        $this->assertNull($link->paidByOperationId);
        $this->assertNull($link->status);
        $this->assertNull($link->rawStatus);
        $this->assertNull($link->securityToken);
    }
}
