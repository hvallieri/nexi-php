<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Enum\ContractType;
use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class ContractSummary implements ResponseModelInterface
{
    /**
     * @param string|null $contractId
     * @param ContractType|null $contractType null when Nexi sends a value unknown to the library: see $rawContractType
     * @param string|null $rawContractType
     * @param string|null $contractExpiryDate
     * @param string|null $contractFrequency
     * @param string|null $paymentMethod
     * @param string|null $paymentCircuit
     * @param string|null $paymentInstrumentInfo
     */
    public function __construct(
        public ?string $contractId,
        public ?ContractType $contractType,
        public ?string $rawContractType,
        public ?string $contractExpiryDate,
        public ?string $contractFrequency,
        public ?string $paymentMethod,
        public ?string $paymentCircuit,
        public ?string $paymentInstrumentInfo,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        $contractType = Extractor::string($data, 'contractType');

        return new self(
            contractId: Extractor::string($data, 'contractId'),
            contractType: ContractType::tryFrom($contractType ?? ''),
            rawContractType: $contractType,
            contractExpiryDate: Extractor::string($data, 'contractExpiryDate'),
            contractFrequency: Extractor::string($data, 'contractFrequency'),
            paymentMethod: Extractor::string($data, 'paymentMethod'),
            paymentCircuit: Extractor::string($data, 'paymentCircuit'),
            paymentInstrumentInfo: Extractor::string($data, 'paymentInstrumentInfo'),
        );
    }
}
