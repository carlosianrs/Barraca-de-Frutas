<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Fruta> $frutas
 */
?>
<div class="frutas index content">
        <br>
        <?= $this->Html->link(__('Vendas'), ['controller'=>'Vendas','action' => 'vendedor'], ['class' => 'button float-right']) ?>
        <h3><?= __('Frutas') ?></h3>

        <?= $this->Form->create(null,['type'=>'get']) ?>
        <?= $this->Form->control('key',['label'=>'Pesquisar','value'=>$this->request->getQuery('key')]) ?>
        <?= $this->Form->submit(__('Submit')) ?>
        <?= $this->Form->end() ?>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('id') ?></th>
                        <th><?= $this->Paginator->sort('nome_fruta') ?></th>
                        <th><?= $this->Paginator->sort('valor') ?></th>
                        <th><?= $this->Paginator->sort('fresca') ?></th>
                        <th><?= $this->Paginator->sort('quantidades') ?></th>
                        <th><?= $this->Paginator->sort('classificacao_id') ?></th>
                        <th class="actions"><?= __('Actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($frutas as $fruta): ?>
                    <tr>
                        <td><?= $this->Number->format($fruta->id) ?></td>
                        <td><?= h($fruta->nome_fruta) ?></td>
                        <td><?= h($fruta->valor) ?></td>
                        <td><?= h($fruta->fresca) ? __('Sim') : __('Não'); ?></td>
                        <td><?= $this->Number->format($fruta->quantidades) ?></td>
                        <td><?= $fruta->has('classificacao') ? $this->Html->link($fruta->classificacao->categoria, ['controller' => 'Classificacaos', 'action' => 'view', $fruta->classificacao->id]) : '' ?></td>
                        <td class="actions">
                            <?= $this->Html->link(__('View'), ['action' => 'views', $fruta->id]) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="paginator">
            <ul class="pagination">
                <?= $this->Paginator->first('<< ' . __('first')) ?>
                <?= $this->Paginator->prev('< ' . __('previous')) ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next(__('next') . ' >') ?>
                <?= $this->Paginator->last(__('last') . ' >>') ?>
            </ul>
            <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
        </div>
</div>
