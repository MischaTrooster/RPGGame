<?php
require_once 'Character.php';
require_once 'CharacterStats.php';
require_once 'Equipment.php';
require_once 'Wallet.php';
require_once 'Item.php';

$jaina = new Character("Jaina", "Mage");
$jainaStats = new CharacterStats(150, 20, 5);
$jainaEquipment = new Equipment(null, null);
$jainaWallet = new Wallet(100);
$jainaSword = new Item("Steel sword", "Steel", 50, 30, 10, 10, null);

$aria = new Character(role: "Archer", name: "Aria");
$ariaStats = new CharacterStats(attack: 30, health: 110);
$ariaEquipment = new Equipment(equippedArmor: null, equippedWeapon: "longbow");
$ariaWallet = new Wallet(100);
$ariaSword = new Item(type: "accessory", name: "Magic Ring", value: 250, attackBonus: 25);

$thorgar = new Character(role: "Mage", name: "Thorgar");
$thorgarStats = new CharacterStats(health: 110, attack: 30);
$thorgarEquipment = new Equipment(equippedArmor: "Wizard Robe", equippedWeapon: "Magic staff");
$thorgarWallet = new Wallet(180);
$thorgarSword = new Item(name: "Mana Potion", type: "consumable", value: 40, healthBonus: 205);

$characters = [
        [
                'Character' => $jaina,
                'CharacterStats' => $jainaStats,
                'Equipment' => $jainaEquipment,
                'Wallet' => $jainaWallet,
                'Item' => $jainaSword,
        ],
        [
                'Character' => $aria,
                'CharacterStats' => $ariaStats,
                'Equipment' => $ariaEquipment,
                'Wallet' => $ariaWallet,
                'Item' => $ariaSword,
        ],
        [
                'Character' => $thorgar,
                'CharacterStats' => $thorgarStats,
                'Equipment' => $thorgarEquipment,
                'Wallet' => $thorgarWallet,
                'Item' => $thorgarSword,
        ]
]
?>
<!DOCTYPE html>
<html>
<body>
<table>
    <tr>
        <th>Name</th>
        <th>Role</th>
        <th>Health</th>
        <th>Attack</th>
        <th>Defense</th>
        <th>Rol</th>
        <th>EquippedWeapon</th>
        <th>EquippedArmor</th>
        <th>Gold</th>
        <th>Name</th>
        <th>Type</th>
        <th>Value</th>
        <th>AttackBonus</th>
        <th>Defensebonus</th>
        <th>Healthbonus</th>
        <th>Specialeffect</th>
    </tr>
    <?php foreach ($characters as $characterData): ?>
        <tr>
            <td><?= $characterData['Character']->getName()?></td>
            <td><?= $characterData['Character']->getRole() ?></td>
            <td><?= $characterData['CharacterStats']->getHealth() ?></td>
            <td><?= $characterData['CharacterStats']->getAttack() ?></td>
            <td><?= $characterData['CharacterStats']->getDefense() ?></td>
            <td>
            <?php
            $equippedWeapon = $characterData['Equipment']->getWeapon();
            echo is_object($equippedWeapon) ? $equippedWeapon->getName() : $equippedWeapon;
             ?>
            </td>
            <td><?= $characterData['Equipment']->getArmor() ?></td>
            <td><?= $characterData['Wallet']->getGold() ?></td>
            <td><?= $characterData['Item']->getName() ?></td>
            <td><?= $characterData['Item']->getType() ?></td>
            <td><?= $characterData['Item']->getValue() ?></td>
            <td><?= $characterData['Item']->getAttackBonus() ?? '' ?></td>
            <td><?= $characterData['Item']->getDefenseBonus() ?? '' ?></td>
            <td><?= $characterData['Item']->getHealthBonus() ?? '' ?></td>
            <td><?= $characterData['Item']->getSpecialEffect() ?? '' ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>