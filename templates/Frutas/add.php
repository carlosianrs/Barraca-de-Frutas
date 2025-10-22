<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Fruta $fruta
 * @var \Cake\Collection\CollectionInterface|string[] $classificacaos
 * @var \Cake\Collection\CollectionInterface|string[] $users
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Frutas'), ['controller'=>'Frutas', 'action' => 'administrador'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="frutas form content">
            <?= $this->Form->create($fruta) ?>
            <fieldset>
                <legend><?= __('Add Fruta') ?></legend>
                <?php
                    echo $this->Form->control('nome_fruta');
                    echo $this->Form->control('valor');
                    echo $this->Form->control('fresca');
                    echo $this->Form->control('quantidades');
                    echo $this->Form->control('classificacao_id', ['options' => $classificacaos]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
