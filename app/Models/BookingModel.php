<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $allowedFields = ['room_id', 'user_id', 'date', 'start_time', 'end_time', 'purpose'];
}
