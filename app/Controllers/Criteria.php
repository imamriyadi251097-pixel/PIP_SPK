<?php

namespace App\Controllers;

use App\Models\CriteriaModel;

class Criteria extends BaseController
{

    public function index()
    {
        $model = new CriteriaModel();
        return view('criteria/list', ['criteria' => $model->findAll()]);
    }

    public function create()
    {
        return view('criteria/create');
    }

    public function store()
    {
        $model = new CriteriaModel();
        $model->save($this->request->getPost());
        return redirect()->to('/criteria');
    }

    public function edit($id)
    {
        $model = new CriteriaModel();
        $criterion = $model->find($id);
        return view('criteria/edit', ['criterion' => $criterion]);
    }

    public function update($id)
    {
        $model = new CriteriaModel();
        $model->update($id, $this->request->getPost());
        return redirect()->to('/criteria');
    }

    public function delete($id)
    {
        $model = new CriteriaModel();
        $model->delete($id);
        return redirect()->to('/criteria');
    }
}
