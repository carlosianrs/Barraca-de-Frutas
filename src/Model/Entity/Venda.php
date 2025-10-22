<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Venda Entity
 *
 * @property int $id
 * @property int $fruta_id
 * @property string $valor
 * @property int $quantidades
 * @property int $desconto_id
 * @property \Cake\I18n\FrozenTime $created
 * @property int|null $user_id
 *
 * @property \App\Model\Entity\Fruta $fruta
 * @property \App\Model\Entity\Desconto $desconto
 * @property \App\Model\Entity\User $user
 */
class Venda extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'fruta_id' => true,
        'valor' => true,
        'quantidades' => true,
        'desconto_id' => true,
        'created' => true,
        'user_id' => true,
        'fruta' => true,
        'desconto' => true,
        'user' => true,
    ];
}
