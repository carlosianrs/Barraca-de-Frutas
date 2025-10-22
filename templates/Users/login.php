<?php
/**
 * @var \App\View\AppView $this
 */
?>
<div class="users form large-9 medium-8 columns content">
	<?= $this->Form->create() ?>
	<fieldset>
		<legend><?= __('Login') ?></legend>
        <?= $this->Form->control('username'); ?>
        <?= $this->Form->control('password'); ?>
	</fieldset>
	<?= $this->Form->submit(__('Entrar')) ?>
	<?= $this->Form->end() ?>
</div>