<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Classificacao $classificacao
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Classificações') ?></h4>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="classificacaos view content">
            <h3><?= h($classificacao->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Categoria') ?></th>
                    <td><?= h($classificacao->categoria) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Frutas') ?></h4>
                <?php if (!empty($classificacao->frutas)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Nome Fruta') ?></th>
                            <th><?= __('Valor') ?></th>
                            <th><?= __('Fresca') ?></th>
                            <th><?= __('Quantidades') ?></th>
                            <th><?= __('Classificacao Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($classificacao->frutas as $frutas) : ?>
                        <tr>
                            <td><?= h($frutas->id) ?></td>
                            <td><?= h($frutas->nome_fruta) ?></td>
                            <td><?= h($frutas->valor) ?></td>
                            <td><?= h($frutas->fresca) ? __('Sim') : __('Não'); ?></td>
                            <td><?= h($frutas->quantidades) ?></td>
                            <td><?= h($classificacao->categoria) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Frutas', 'action' => 'view', $frutas->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Frutas', 'action' => 'edit', $frutas->id]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['controller' => 'Frutas', 'action' => 'delete', $frutas->id], ['confirm' => __('Are you sure you want to delete # {0}?', $frutas->id)]) ?>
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
