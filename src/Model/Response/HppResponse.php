<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class HppResponse implements ResponseModelInterface
{
    public function __construct(
        public ?string $hostedPage,
        public ?string $securityToken,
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
            hostedPage: Extractor::string($data, 'hostedPage'),
            securityToken: Extractor::string($data, 'securityToken'),
        );
    }
}
