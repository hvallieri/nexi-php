<?php declare(strict_types=1);

namespace Hval\Nexi\Tests\Unit\Model\Response;

use Hval\Nexi\Enum\ContractType;
use Hval\Nexi\Model\Response\ContractsByCustomerResponse;
use Hval\Nexi\Model\Response\ContractSummary;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(ContractsByCustomerResponse::class)]
#[CoversClass(ContractSummary::class)]
class ContractsByCustomerResponseTest extends TestCase
{
    public function testFromArrayPopulatesAllFields(): void
    {
        $response = ContractsByCustomerResponse::fromArray([
            'customerId' => 'CUST-001',
            'contracts' => [
                [
                    'contractId' => 'CONTR-001',
                    'contractType' => 'MIT_UNSCHEDULED',
                    'contractExpiryDate' => '2025-12-31',
                    'contractFrequency' => '30',
                    'paymentMethod' => 'CARD',
                    'paymentCircuit' => 'VISA',
                    'paymentInstrumentInfo' => '************1234',
                ],
            ],
        ]);

        $this->assertSame('CUST-001', $response->customerId);
        $this->assertCount(1, $response->contracts);

        $contract = $response->contracts[0];
        $this->assertSame('CONTR-001', $contract->contractId);
        $this->assertSame(ContractType::MitUnscheduled, $contract->contractType);
        $this->assertSame('MIT_UNSCHEDULED', $contract->rawContractType);
        $this->assertSame('2025-12-31', $contract->contractExpiryDate);
        $this->assertSame('30', $contract->contractFrequency);
        $this->assertSame('CARD', $contract->paymentMethod);
        $this->assertSame('VISA', $contract->paymentCircuit);
        $this->assertSame('************1234', $contract->paymentInstrumentInfo);
    }

    public function testFromArrayWithEmptyContractsReturnsEmptyArray(): void
    {
        $response = ContractsByCustomerResponse::fromArray([
            'customerId' => 'CUST-001',
            'contracts' => [],
        ]);

        $this->assertSame('CUST-001', $response->customerId);
        $this->assertSame([], $response->contracts);
    }

    public function testFromArraySkipsContractsThatAreNotObjects(): void
    {
        $response = ContractsByCustomerResponse::fromArray([
            'contracts' => ['text', ['contractId' => 'CONTR-001'], null],
        ]);

        $this->assertCount(1, $response->contracts);
        $this->assertSame('CONTR-001', $response->contracts[0]->contractId);
    }

    public function testFromArrayWithMissingFieldsReturnsNulls(): void
    {
        $response = ContractsByCustomerResponse::fromArray([]);

        $this->assertNull($response->customerId);
        $this->assertSame([], $response->contracts);
    }

    public function testContractSummaryKeepsUnknownContractTypeAsRawString(): void
    {
        $contract = ContractSummary::fromArray(['contractType' => 'MIT_INSTALMENT']);

        $this->assertNull($contract->contractType);
        $this->assertSame('MIT_INSTALMENT', $contract->rawContractType);
    }

    public function testContractSummaryFromArrayWithMissingFieldsReturnsNulls(): void
    {
        $contract = ContractSummary::fromArray([]);

        $this->assertNull($contract->contractId);
        $this->assertNull($contract->contractType);
        $this->assertNull($contract->rawContractType);
        $this->assertNull($contract->contractExpiryDate);
        $this->assertNull($contract->contractFrequency);
        $this->assertNull($contract->paymentMethod);
        $this->assertNull($contract->paymentCircuit);
        $this->assertNull($contract->paymentInstrumentInfo);
    }
}
