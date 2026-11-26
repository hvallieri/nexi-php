<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class PayByLinkResponse implements ResponseModelInterface
{
    public function __construct(
        public ?PaymentLink $paymentLink,
    ) {
    }

    /**
     * Nexi returns the securityToken at the root of the response, next to paymentLink:
     * it is passed to the PaymentLink so that PaymentLink::$securityToken holds it.
     *
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        if (is_array($data['paymentLink'] ?? null) === false) {
            return new self(null);
        }

        return new self(
            PaymentLink::fromArray(Extractor::array($data, 'paymentLink') + ['securityToken' => Extractor::string($data, 'securityToken')]),
        );
    }
}
