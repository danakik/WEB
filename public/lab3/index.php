<?php
require_once "SavingsAccount.php";

echo "<h3>Тест звичайного рахунку</h3>";

try {
    $acc1 = new BankAccount(100, "USD");

    $acc1->deposit(50);
    echo "Після поповнення: " . $acc1->getBalance() . "<br>";

    $acc1->withdraw(30);
    echo "Після зняття: " . $acc1->getBalance() . "<br>";

    $acc1->withdraw(500);

} catch (Exception $e) {
    echo "Помилка: " . $e->getMessage() . "<br>";
}

echo "<h3>Тест накопичувального рахунку</h3>";

try {
    $acc2 = new SavingsAccount(200, "EUR");

    echo "Початковий баланс: " . $acc2->getBalance() . "<br>";

    $acc2->applyInterest();
    echo "Після нарахування відсотків: " . $acc2->getBalance() . "<br>";

    $acc2->deposit(-10);

} catch (Exception $e) {
    echo "Помилка: " . $e->getMessage();
}
?>