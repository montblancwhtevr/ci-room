<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\RoomModel;

class RoomController extends BaseController
{
    public function index()
    {
        return $this->response->setJSON((new RoomModel())->findAll());
    }

    public function toggle($id)
    {
        $data = $this->request->getJSON(true);
        $model = new RoomModel();
        $model->update($id, ['active' => $data['active'] ? 1 : 0]);
        return $this->response->setJSON(['status' => 'ok']);
    }
    public function create()
    {
        $data = $this->request->getJSON(true);
        $model = new RoomModel();
        $model->insert($data);
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function update($id)
    {
        $data = $this->request->getJSON(true);
        $model = new RoomModel();
        $model->update($id, $data);
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function delete($id)
    {
        $model = new RoomModel();
        $model->delete($id);
        return $this->response->setJSON(['status' => 'ok']);
    }
}
