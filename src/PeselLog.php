<?php

namespace Blase\PeselInfoPlugin;


final class PeselLog
{
    public static function fromTransactionLog(array $data): self
    {
        $message = array_pop($data['messages']);
        $dataData = $message['data'];

        $reserved = match($dataData['reserved']['value']) {
            '0' => false,
            '1' => true,
            default => throw new \Exception()
        };

        return new self(
            userName: $data['login'],
            checkDate: (new \DateTime())->setTimestamp(intval($data['time'])),
            isRestricted: $reserved,
            pesel: $dataData['ssn']['value'],
            customerID: $message['keys']['customerid']['value'],
        );
    }

    private string $cName;
    private string $cLastName;

    public function __construct(
        public readonly string $userName,
        public readonly \DateTime $checkDate,
        public readonly bool $isRestricted,
        public readonly string $pesel,
        public readonly int $customerID
    ) {
    }

    public function checkDateString(): string
    {
        return $this->checkDate->format('Y-m-d H:i:s');
    }

    public function isRestrictedString(): string
    {
        return $this->isRestricted ? 'TAK' : 'NIE';
    }

    public function fetchCustomerData(): void
    {
        $DB = \LMSDB::getInstance();
        $result = $DB->GetRow(
            'SELECT name, lastname from customers where id=?',
            [$this->customerID]
        );

        $this->cName = $result['name'];
        $this->cLastName = $result['lastname'];
    }

    public function customerInfoString(): string
    {
        return sprintf(
            '(#%d) %s %s',
            $this->customerID,
            $this->cLastName,
            $this->cName,
        );
    }
}
