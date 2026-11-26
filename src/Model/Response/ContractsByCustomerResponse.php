<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class ContractsByCustomerResponse implements ResponseModelInterface
{
    /**
     * @param string|null $customerId
     * @param list<ContractSummary> $contracts
     */
    public function __construct(
        public ?string $customerId,
        public array $contracts,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new self(
            customerId: Extractor::string($data, 'customerId'),
            contracts: array_map(ContractSummary::fromArray(...), Extractor::list($data, 'contracts')),
        );
    }
}
