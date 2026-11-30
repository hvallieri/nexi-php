<?php declare(strict_types=1);

namespace Hval\Nexi\Service;

use Hval\Nexi\Exception\NexiException;
use Hval\Nexi\Model\Response\PaymentMethod;
use Hval\Nexi\Utils\Extractor;
use Psr\Http\Client\ClientExceptionInterface;

class PaymentMethodService extends AbstractService
{
    /**
     * Retrieves the list of payment methods supported by the merchant's contract.
     *
     * @see https://developer.nexi.it/en/api/get-payment_methods
     *
     * @throws NexiException
     * @throws ClientExceptionInterface
     *
     * @return list<PaymentMethod>
     */
    public function listAll(): array
    {
        $data = $this->parseResponse(
            $this->get($this->baseUrl . '/payment_methods'),
        );

        return array_map(PaymentMethod::fromArray(...), Extractor::list($data, 'paymentMethods'));
    }
}
