<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BookingModel;

class BookingController extends BaseController
{
    public function index()
    {
        return $this->response->setJSON((new BookingModel())->findAll());
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        $data['user_id'] = session()->get('user_id') ?? 1; // Default to user 1 if not logged in
        (new BookingModel())->insert($data);
        return $this->response->setJSON(['status' => 'ok']);
    }

    public function delete($id)
    {
        (new BookingModel())->delete($id);
        return $this->response->setJSON(['status' => 'deleted']);
    }
}
