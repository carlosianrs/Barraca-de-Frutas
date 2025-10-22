<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Fruta Entity
 *
 * @property int $id
 * @property string $nome_fruta
 * @property string $valor
 * @property bool $fresca
 * @property int $quantidades
 * @property int $classificacao_id
 * @property int|null $user_id
 *
 * @property \App\Model\Entity\Classificacao $classificacao
 * @property \App\Model\Entity\User $user
 */
class Fruta extends Entity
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
        'nome_fruta' => true,
        'valor' => true,
        'fresca' => true,
        'quantidades' => true,
        'classificacao_id' => true,
        'user_id' => true,
        'classificacao' => true,
        'user' => true,
    ];
}
