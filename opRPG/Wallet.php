<?php
class Wallet
{
    public function __construct(public int $gold = 100)
    {
    }
    public function displayWallet()
    {
        return $this->gold;
    }

    public function getGold()
    {
        return $this->gold;
    }
}


