<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Enum\OperationResult;
use Hval\Nexi\Enum\OperationType;
use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class OrderResponse implements ResponseModelInterface
{
    /**
     * @param string|null $orderId
     * @param OperationResult|null $lastOperationResult result of the most recent operation; null when Nexi sends a value unknown to the library: see $rawLastOperationResult
     * @param string|null $rawLastOperationResult
     * @param string|null $authorizedAmount
     * @param string|null $capturedAmount
     * @param OperationType|null $lastOperationType null when Nexi sends a value unknown to the library: see $rawLastOperationType
     * @param string|null $rawLastOperationType
     * @param string|null $lastOperationTime
     * @param list<array<string, mixed>> $operations in chronological order, oldest first
     * @param array<string, mixed> $raw
     */
    public function __construct(
        public ?string $orderId,
        public ?OperationResult $lastOperationResult,
        public ?string $rawLastOperationResult,
        public ?string $authorizedAmount,
        public ?string $capturedAmount,
        public ?OperationType $lastOperationType,
        public ?string $rawLastOperationType,
        public ?string $lastOperationTime,
        public array $operations,
        public array $raw,
    ) {
    }

    public function isAuthorized(): bool
    {
        return $this->lastOperationResult === OperationResult::Authorized;
    }

    public function isExecuted(): bool
    {
        return $this->lastOperationResult === OperationResult::Executed;
    }

    /**
     * Nexi lists the operations oldest first: the last one determines the last operation result.
     *
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        $orderStatus = Extractor::array($data, 'orderStatus');
        $operations = Extractor::list($data, 'operations');
        $lastOperation = $operations === [] ? [] : $operations[count($operations) - 1];
        $lastOperationResult = Extractor::string($lastOperation, 'operationResult');
        $lastOperationType = Extractor::string($orderStatus, 'lastOperationType');

        return new self(
            orderId: Extractor::string(Extractor::array($orderStatus, 'order'), 'orderId'),
            lastOperationResult: OperationResult::tryFrom($lastOperationResult ?? ''),
            rawLastOperationResult: $lastOperationResult,
            authorizedAmount: Extractor::string($orderStatus, 'authorizedAmount'),
            capturedAmount: Extractor::string($orderStatus, 'capturedAmount'),
            lastOperationType: OperationType::tryFrom($lastOperationType ?? ''),
            rawLastOperationType: $lastOperationType,
            lastOperationTime: Extractor::string($orderStatus, 'lastOperationTime'),
            operations: $operations,
            raw: $data,
        );
    }
}
