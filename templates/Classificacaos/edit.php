<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Classificacao $classificacao
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $classificacao->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $classificacao->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Classificacaos'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column-responsive column-80">
        <div class="classificacaos form content">
            <?= $this->Form->create($classificacao) ?>
            <fieldset>
                <legend><?= __('Edit Classificacao') ?></legend>
                <?php
                    echo $this->Form->control('categoria');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
