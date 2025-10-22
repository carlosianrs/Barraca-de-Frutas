<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Fruta $fruta
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Frutas'), ['action' => 'vendedor'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="frutas view content">
            <h3><?= h($fruta->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Nome Fruta') ?></th>
                    <td><?= h($fruta->nome_fruta) ?></td>
                </tr>
                <tr>
                    <th><?= __('Valor') ?></th>
                    <td><?= h($fruta->valor) ?></td>
                </tr>
                <tr>
                    <th><?= __('Classificacao') ?></th>
                    <td><?= $fruta->has('classificacao') ? $this->Html->link($fruta->classificacao->categoria, ['controller' => 'Classificacaos', 'action' => 'view', $fruta->classificacao->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($fruta->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantidades') ?></th>
                    <td><?= $this->Number->format($fruta->quantidades) ?></td>
                </tr>
                <tr>
                    <th><?= __('Fresca') ?></th>
                    <td><?= $fruta->fresca ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
