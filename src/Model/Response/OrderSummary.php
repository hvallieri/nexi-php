<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Enum\OperationType;
use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class OrderSummary implements ResponseModelInterface
{
    /**
     * @param string|null $orderId
     * @param string|null $amount
     * @param string|null $currency
     * @param string|null $customerId
     * @param string|null $description
     * @param string|null $customField
     * @param string|null $authorizedAmount
     * @param string|null $capturedAmount
     * @param OperationType|null $lastOperationType null when Nexi sends a value unknown to the library: see $rawLastOperationType
     * @param string|null $rawLastOperationType
     * @param string|null $lastOperationTime
     * @param list<string>|null $termsAndConditionsIds
     */
    public function __construct(
        public ?string $orderId,
        public ?string $amount,
        public ?string $currency,
        public ?string $customerId,
        public ?string $description,
        public ?string $customField,
        public ?string $authorizedAmount,
        public ?string $capturedAmount,
        public ?OperationType $lastOperationType,
        public ?string $rawLastOperationType,
        public ?string $lastOperationTime,
        public ?array $termsAndConditionsIds,
    ) {
    }

    /**
     * Nexi nests the order fields under "order"; amounts and last operation are at the root of the item.
     *
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        $order = Extractor::array($data, 'order');
        $lastOperationType = Extractor::string($data, 'lastOperationType');

        return new self(
            orderId: Extractor::string($order, 'orderId'),
            amount: Extractor::string($order, 'amount'),
            currency: Extractor::string($order, 'currency'),
            customerId: Extractor::string($order, 'customerId'),
            description: Extractor::string($order, 'description'),
            customField: Extractor::string($order, 'customField'),
            authorizedAmount: Extractor::string($data, 'authorizedAmount'),
            capturedAmount: Extractor::string($data, 'capturedAmount'),
            lastOperationType: OperationType::tryFrom($lastOperationType ?? ''),
            rawLastOperationType: $lastOperationType,
            lastOperationTime: Extractor::string($data, 'lastOperationTime'),
            termsAndConditionsIds: Extractor::stringList($order, 'termsAndConditionsIds'),
        );
    }
}
