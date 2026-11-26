<?php declare(strict_types=1);

namespace Hval\Nexi\Model\Response;

use Hval\Nexi\Enum\PaymentLinkStatus;
use Hval\Nexi\Model\ResponseModelInterface;
use Hval\Nexi\Utils\Extractor;

final readonly class PaymentLink implements ResponseModelInterface
{
    /**
     * @param string|null $linkId
     * @param string|null $amount
     * @param string|null $expirationDate
     * @param string|null $link
     * @param string|null $paidByOperationId
     * @param PaymentLinkStatus|null $status null when Nexi sends a value unknown to the library: see $rawStatus
     * @param string|null $rawStatus
     * @param string|null $securityToken only in the response of PayByLinkService::create()
     */
    public function __construct(
        public ?string $linkId,
        public ?string $amount,
        public ?string $expirationDate,
        public ?string $link,
        public ?string $paidByOperationId,
        public ?PaymentLinkStatus $status,
        public ?string $rawStatus,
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
        $status = Extractor::string($data, 'status');

        return new self(
            linkId: Extractor::string($data, 'linkId'),
            amount: Extractor::string($data, 'amount'),
            expirationDate: Extractor::string($data, 'expirationDate'),
            link: Extractor::string($data, 'link'),
            paidByOperationId: Extractor::string($data, 'paidByOperationId'),
            status: PaymentLinkStatus::tryFrom($status ?? ''),
            rawStatus: $status,
            securityToken: Extractor::string($data, 'securityToken'),
        );
    }
}
