<?php

class Item
{
    public function __construct(public string $name, public string $type, public string $value, public int $attackBonus = 0, public int $defenseBonus = 0, public int $healthBonus = 0, public ?string $specialEffect = null)
    {
    }

    public function displayItem()
    {
        return $this->name . " " . $this->type . " " . $this->value . " " . $this->attackBonus . " " . $this->healthBonus . " " . $this->specialEffect . " " . $this->defenseBonus;
    }

    public function toString()
    {
        return $this->name . " " . $this->type . " " . $this->value . " " . $this->attackBonus . " " . $this->healthBonus . " " . $this->specialEffect . " " . $this->defenseBonus;
    }

    public function getName()
    {
        return ucfirst($this->name);
    }

    public function getType()
    {
        return ucfirst($this->type);
    }

    public function getValue()
    {
        return ($this->value);
    }

    public function getAttackBonus()
    {
        return ($this->attackBonus);
    }
    public function getDefenseBonus()
    {
        return ($this->defenseBonus);
    }

    public function getHealthBonus()
    {
        return ($this->healthBonus);
    }

    public function getSpecialEffect()
    {
        if (empty($this->specialEffect)) {
            return "geen special effect";
        }
        return $this->specialEffect;
    }
}



