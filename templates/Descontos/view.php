<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Desconto $desconto
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Desconto'), ['action' => 'edit', $desconto->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Desconto'), ['action' => 'delete', $desconto->id], ['confirm' => __('Are you sure you want to delete # {0}?', $desconto->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Descontos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Desconto'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="descontos view content">
            <h3><?= h($desconto->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Desconto') ?></th>
                    <td><?= h($desconto->desconto) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($desconto->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Vendas') ?></h4>
                <?php if (!empty($desconto->vendas)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Fruta Id') ?></th>
                            <th><?= __('Valor') ?></th>
                            <th><?= __('Quantidades') ?></th>
                            <th><?= __('Desconto Id') ?></th>
                            <th><?= __('Created') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($desconto->vendas as $vendas) : ?>
                        <tr>
                            <td><?= h($vendas->id) ?></td>
                            <td><?= h($vendas->fruta_id) ?></td>
                            <td><?= h($vendas->valor) ?></td>
                            <td><?= h($vendas->quantidades) ?></td>
                            <td><?= h($vendas->desconto_id) ?></td>
                            <td><?= h($vendas->created) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Vendas', 'action' => 'view', $vendas->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Vendas', 'action' => 'edit', $vendas->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Vendas', 'action' => 'delete', $vendas->id], ['confirm' => __('Are you sure you want to delete # {0}?', $vendas->id)]) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
