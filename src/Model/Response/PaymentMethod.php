<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Enum\PaymentMethodType;
use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class PaymentMethod implements ResponseModelInterface
{
    /**
     * @param PaymentMethodType|null $paymentMethodType null when Nexi sends a value unknown to the library: see $rawPaymentMethodType
     * @param string|null $rawPaymentMethodType
     * @param string|null $circuit
     * @param string|null $imageLink
     * @param bool|null $recurringSupported
     * @param bool|null $oneClickSupported
     */
    public function __construct(
        public ?PaymentMethodType $paymentMethodType,
        public ?string $rawPaymentMethodType,
        public ?string $circuit,
        public ?string $imageLink,
        public ?bool $recurringSupported,
        public ?bool $oneClickSupported,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        $paymentMethodType = Extractor::string($data, 'paymentMethodType');

        return new self(
            paymentMethodType: PaymentMethodType::tryFrom($paymentMethodType ?? ''),
            rawPaymentMethodType: $paymentMethodType,
            circuit: Extractor::string($data, 'circuit'),
            imageLink: Extractor::string($data, 'imageLink'),
            recurringSupported: Extractor::bool($data, 'recurringSupported'),
            oneClickSupported: Extractor::bool($data, 'oneClickSupported'),
        );
    }
}
