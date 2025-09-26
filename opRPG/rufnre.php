<?php

echo "<table>";
foreach ($characters as $character) {
    echo "<tr> 
            <td>" . $character->getName() . "</td>
            <td>" . $character->getRole() . "</td>
          </tr>";
}


foreach ($characterStats as $character) {
    echo "<tr> 
            <td>" . $characterstats->health . "</td>
            <td>" . $character->attack . "</td>
            <td>" . $character->defense . "</td>
          </tr>";
}
echo "</table>";



<td> $character->equippedWeapon </td>
        <td> $character->equippedArmor </td>
        <td> $character->gold </td>
        <td> $character->name </td>
        <td> $character->type </td>
        <td> $character->value </td>
        <td> $character->attackBonus </td>
        <td> $character->defenseBonus </td>
        <td> $character->healtBonus </td>
        <td> $character->specialEffect </td>

        </tr>";





//echo $jaina->getName();
//echo $jaina->getRole();
//echo $jainaStats->getHealth();
//echo $jainaStats->getAttack();
//echo $jainaStats->getDefense();
//echo $jainaEquipment->getWeapon();
//echo $jainaEquipment->getArmor();
//echo $jainaWallet->getGold();
//echo $jainaSword->getName();
//echo $jainaSword->getValue();
//echo $jainaSword->getType();
//echo $jainaSword->getAttackBonus();
//echo $jainaSword->getHealthBonus();
//echo $jainaSword->getSpecialEffect();

//weergave van display
//echo "<pre>";
//echo $jaina->displayInfo();
//echo $jainaStats->displayStats();
//echo $jainaEquipment->displayEquipment();
//echo $jainaWallet->displayWallet();
//echo $jainaSword->displayItem();
//echo $jainaSword->toString();
//echo "</pre>";

//return "<p>" . ucfirst($this->name) . "</p>"; (alleen index)



?> 


