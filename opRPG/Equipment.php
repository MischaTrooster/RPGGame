<?php

class Equipment
{
    public function __construct(public ?string $equippedWeapon = null, public ?string $equippedArmor = null)
    {
    }

    public function displayEquipment()
    {
        return $this->equippedWeapon . " " . $this->equippedArmor;
    }
    public function getWeapon()
    {
        if ($this->equippedWeapon === null) {
            return "Geen wapen geladen";
        } else return ($this->equippedWeapon);
    }

    public function getArmor()
    {
        if ($this->equippedArmor === null) {
            return "Geen armor geladen";
        } else return ($this->equippedArmor);
    }

}




//  return $this->firstname ?? "voorNaam";

