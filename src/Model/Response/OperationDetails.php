<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Enum\Channel;
use Hval\Nexi\Enum\OperationResult;
use Hval\Nexi\Enum\OperationType;
use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class OperationDetails implements ResponseModelInterface
{
    /**
     * @param string|null $orderId
     * @param string|null $operationId
     * @param Channel|null $channel null when Nexi sends a value unknown to the library: see $rawChannel
     * @param string|null $rawChannel
     * @param OperationType|null $operationType null when Nexi sends a value unknown to the library: see $rawOperationType
     * @param string|null $rawOperationType
     * @param OperationResult|null $operationResult null when Nexi sends a value unknown to the library: see $rawOperationResult
     * @param string|null $rawOperationResult
     * @param string|null $operationTime
     * @param string|null $paymentMethod
     * @param string|null $paymentCircuit
     * @param string|null $paymentInstrumentInfo
     * @param string|null $paymentEndToEndId
     * @param string|null $cancelledOperationId
     * @param string|null $operationAmount
     * @param string|null $operationCurrency
     * @param string|null $paymentLinkId
     * @param string|null $terminalId read from additionalData, where Nexi sends it (e.g. on MIT operations)
     * @param list<array<string, mixed>> $warnings
     * @param array<string, mixed> $customerInfo
     * @param array<string, mixed> $additionalData fields specific to the payment method (e.g. authorizationCode, threeDS)
     */
    public function __construct(
        public ?string $orderId,
        public ?string $operationId,
        public ?Channel $channel,
        public ?string $rawChannel,
        public ?OperationType $operationType,
        public ?string $rawOperationType,
        public ?OperationResult $operationResult,
        public ?string $rawOperationResult,
        public ?string $operationTime,
        public ?string $paymentMethod,
        public ?string $paymentCircuit,
        public ?string $paymentInstrumentInfo,
        public ?string $paymentEndToEndId,
        public ?string $cancelledOperationId,
        public ?string $operationAmount,
        public ?string $operationCurrency,
        public ?string $paymentLinkId,
        public ?string $terminalId,
        public array $warnings = [],
        public array $customerInfo = [],
        public array $additionalData = [],
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        $channel = Extractor::string($data, 'channel');
        $operationType = Extractor::string($data, 'operationType');
        $operationResult = Extractor::string($data, 'operationResult');
        $additionalData = Extractor::array($data, 'additionalData');

        return new self(
            orderId: Extractor::string($data, 'orderId'),
            operationId: Extractor::string($data, 'operationId'),
            channel: Channel::tryFrom($channel ?? ''),
            rawChannel: $channel,
            operationType: OperationType::tryFrom($operationType ?? ''),
            rawOperationType: $operationType,
            operationResult: OperationResult::tryFrom($operationResult ?? ''),
            rawOperationResult: $operationResult,
            operationTime: Extractor::string($data, 'operationTime'),
            paymentMethod: Extractor::string($data, 'paymentMethod'),
            paymentCircuit: Extractor::string($data, 'paymentCircuit'),
            paymentInstrumentInfo: Extractor::string($data, 'paymentInstrumentInfo'),
            paymentEndToEndId: Extractor::string($data, 'paymentEndToEndId'),
            cancelledOperationId: Extractor::string($data, 'cancelledOperationId'),
            operationAmount: Extractor::string($data, 'operationAmount'),
            operationCurrency: Extractor::string($data, 'operationCurrency'),
            paymentLinkId: Extractor::string($data, 'paymentLinkId'),
            terminalId: Extractor::string($additionalData, 'terminalId'),
            warnings: Extractor::list($data, 'warnings'),
            customerInfo: Extractor::array($data, 'customerInfo'),
            additionalData: $additionalData,
        );
    }
}
