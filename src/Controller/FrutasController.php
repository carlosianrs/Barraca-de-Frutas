<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\AppController;
/**
 * Frutas Controller
 *
 * @property \App\Model\Table\FrutasTable $Frutas
 * @method \App\Model\Entity\Fruta[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class FrutasController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function administrador()
    {
        $this->paginate = [
            'contain' => ['Classificacaos', 'Users'],
        ];
        $frutas = $this->paginate($this->Frutas);

        $this->set(compact('frutas'));
    }
    
    public function vendedor()
    {	
	    $key = $this->request->getQuery('key');
	    if($key){	
		    //$query = $this->Frutas->findAllByNome_fruta(ucfirst(strtolower(strval($key))));
		    //$query = $this->Frutas->findAllByClassificacao_id(intval($key));
		    $query = $this->Frutas->find('all')
		    			->where(['Or'=>['categoria like'=>'%'.ucwords(strtolower($key)).'%',
		    				'nome_fruta like'=>'%'.ucfirst(strtolower($key)).'%']]);
	    }else{
		    $query = $this->Frutas;
	    }
        $this->paginate = [
            'contain' => ['Classificacaos', 'Users'],
        ];
        $frutas = $this->paginate($query);

        $this->set(compact('frutas'));
    }

    /**
     * View method
     *
     * @param string|null $id Fruta id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $fruta = $this->Frutas->get($id, [
            'contain' => ['Classificacaos', 'Users'],
        ]);

        $this->set(compact('fruta'));
    }
    
    public function views($id = null)
    {
        $fruta = $this->Frutas->get($id, [
            'contain' => ['Classificacaos', 'Users'],
        ]);

        $this->set(compact('fruta'));
    }
    
    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $fruta = $this->Frutas->newEmptyEntity();
        if ($this->request->is('post')) {
            $fruta = $this->Frutas->patchEntity($fruta, $this->request->getData());
            if ($this->Frutas->save($fruta)) {
                $this->Flash->success(__('The fruta has been saved.'));

                return $this->redirect(['action' => 'administrador']);
            }
            $this->Flash->error(__('The fruta could not be saved. Please, try again.'));
        }
        $classificacaos = $this->Frutas->Classificacaos->find('list', ['limit' => 200])->all();
        $users = $this->Frutas->Users->find('list', ['limit' => 200])->all();
        $this->set(compact('fruta', 'classificacaos', 'users'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Fruta id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $fruta = $this->Frutas->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $fruta = $this->Frutas->patchEntity($fruta, $this->request->getData());
            if ($this->Frutas->save($fruta)) {
                $this->Flash->success(__('The fruta has been saved.'));

                return $this->redirect(['action' => 'administrador']);
            }
            $this->Flash->error(__('The fruta could not be saved. Please, try again.'));
        }
        $classificacaos = $this->Frutas->Classificacaos->find('list', ['limit' => 200])->all();
        $users = $this->Frutas->Users->find('list', ['limit' => 200])->all();
        $this->set(compact('fruta', 'classificacaos', 'users'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Fruta id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $fruta = $this->Frutas->get($id);
        if ($this->Frutas->delete($fruta)) {
            $this->Flash->success(__('The fruta has been deleted.'));
        } else {
            $this->Flash->error(__('The fruta could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'administrador']);
    }
}
