<?php

namespace App\Repositories;

use App\Models\MoneyAccount;

interface MoneyAccountRepositoryInterface{
    public function getAllMoneyAccounts();
    public function getAuthMoneyAccounts();

    public function getAllCurrencies();
    public function storeMoneyAccount($newMoneyAccount);
    public function updateMoneyAccount($updateMoneyAccout ,MoneyAccount $moneyAccount);
    public function deleteMoneyAccount(MoneyAccount $moneyAccount);
    public function deleteMoneyAccountBySelection(array $array);

    public function storeMoneyExchange(array $array);
    
}