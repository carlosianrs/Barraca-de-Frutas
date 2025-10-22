<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Classificacaos Model
 *
 * @property \App\Model\Table\FrutasTable&\Cake\ORM\Association\HasMany $Frutas
 *
 * @method \App\Model\Entity\Classificacao newEmptyEntity()
 * @method \App\Model\Entity\Classificacao newEntity(array $data, array $options = [])
 * @method \App\Model\Entity\Classificacao[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Classificacao get($primaryKey, $options = [])
 * @method \App\Model\Entity\Classificacao findOrCreate($search, ?callable $callback = null, $options = [])
 * @method \App\Model\Entity\Classificacao patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Classificacao[] patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Classificacao|false save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Classificacao saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Classificacao[]|\Cake\Datasource\ResultSetInterface|false saveMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Classificacao[]|\Cake\Datasource\ResultSetInterface saveManyOrFail(iterable $entities, $options = [])
 * @method \App\Model\Entity\Classificacao[]|\Cake\Datasource\ResultSetInterface|false deleteMany(iterable $entities, $options = [])
 * @method \App\Model\Entity\Classificacao[]|\Cake\Datasource\ResultSetInterface deleteManyOrFail(iterable $entities, $options = [])
 */
class ClassificacaosTable extends Table
{
    /**
     * Initialize method
     *
     * @param array $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('classificacaos');
        $this->setDisplayField('categoria');
        $this->setPrimaryKey('id');

        $this->hasMany('Frutas', [
            'foreignKey' => 'classificacao_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('categoria')
            ->maxLength('categoria', 20)
            ->requirePresence('categoria', 'create')
            ->notEmptyString('categoria');

        return $validator;
    }
}
