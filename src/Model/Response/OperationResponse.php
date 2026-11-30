<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class OperationResponse implements ResponseModelInterface
{
    /**
     * @param string|null $operationId
     * @param string|null $operationTime
     * @param array<string, mixed> $raw
     */
    public function __construct(
        public ?string $operationId,
        public ?string $operationTime,
        public array $raw,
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
            operationId: Extractor::string($data, 'operationId'),
            operationTime: Extractor::string($data, 'operationTime'),
            raw: $data,
        );
    }
}
