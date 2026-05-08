<?php
require_once "AccountInterface.php";

class BankAccount implements AccountInterface {

    const MIN_BALANCE = 0;

    protected $balance;
    protected $currency;

    public function __construct($balance = 0, $currency = "USD") {
        $this->balance = $balance;
        $this->currency = $currency;
    }

    public function deposit($amount) {
        if ($amount <= 0) {
            throw new Exception("Сума поповнення має бути більше 0");
        }
        $this->balance += $amount;
    }

    public function withdraw($amount) {
        if ($amount <= 0) {
            throw new Exception("Сума зняття має бути більше 0");
        }

        if ($this->balance - $amount < self::MIN_BALANCE) {
            throw new Exception("Недостатньо коштів");
        }

        $this->balance -= $amount;
    }

    public function getBalance() {
        return $this->balance . " " . $this->currency;
    }
}
?>