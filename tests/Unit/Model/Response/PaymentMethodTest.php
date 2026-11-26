<?php declare(strict_types=1);

namespace Hval\Nexi\Tests\Unit\Model\Response;

use Hval\Nexi\Enum\PaymentMethodType;
use Hval\Nexi\Model\Response\PaymentMethod;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(PaymentMethod::class)]
class PaymentMethodTest extends TestCase
{
    public function testFromArrayPopulatesAllFields(): void
    {
        $method = PaymentMethod::fromArray([
            'circuit' => 'VISA',
            'imageLink' => 'https://example.com/visa.png',
            'oneClickSupported' => false,
            'paymentMethodType' => 'CARDS',
            'recurringSupported' => true,
        ]);

        $this->assertSame(PaymentMethodType::Cards, $method->paymentMethodType);
        $this->assertSame('CARDS', $method->rawPaymentMethodType);
        $this->assertSame('VISA', $method->circuit);
        $this->assertSame('https://example.com/visa.png', $method->imageLink);
        $this->assertTrue($method->recurringSupported);
        $this->assertFalse($method->oneClickSupported);
    }

    public function testFromArrayKeepsUnknownPaymentMethodTypeAsRawString(): void
    {
        $method = PaymentMethod::fromArray(['paymentMethodType' => 'CARD']);

        $this->assertNull($method->paymentMethodType);
        $this->assertSame('CARD', $method->rawPaymentMethodType);
    }

    public function testFromArrayIgnoresMethodType(): void
    {
        $method = PaymentMethod::fromArray(['methodType' => 'CARDS']);

        $this->assertNull($method->paymentMethodType);
        $this->assertNull($method->rawPaymentMethodType);
    }

    public function testFromArrayWithMissingFieldsReturnsNulls(): void
    {
        $method = PaymentMethod::fromArray([]);

        $this->assertNull($method->paymentMethodType);
        $this->assertNull($method->rawPaymentMethodType);
        $this->assertNull($method->circuit);
        $this->assertNull($method->imageLink);
        $this->assertNull($method->recurringSupported);
        $this->assertNull($method->oneClickSupported);
    }

    public function testFromArrayIgnoresBooleansOfOtherTypes(): void
    {
        $method = PaymentMethod::fromArray([
            'recurringSupported' => 1,
            'oneClickSupported' => 'false',
        ]);

        $this->assertNull($method->recurringSupported);
        $this->assertNull($method->oneClickSupported);
    }
}
