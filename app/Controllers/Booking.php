<?php

namespace App\Controllers;

class Booking extends BaseController
{
    public function index()
    {
        return view('booking/index', [
            'title' => 'Manajemen Booking Ruangan'
        ]);
    }
}
