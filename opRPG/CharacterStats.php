<?php

class CharacterStats
{

    public function __construct(public string $health, public string $attack,public int $defense = 5)
    {
    }
    public function displayStats()
    {
        return $this->health . " " . $this->attack . " " . $this->defense;
    }
    public function getHealth()
    {
        return $this->health;
    }
    public function getAttack()
    {
        return $this->attack;
    }

    public function getDefense()
    {
        return $this->defense;
    }

}





