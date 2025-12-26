<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table = 'rooms';
    protected $allowedFields = ['name', 'floor', 'capacity', 'tags', 'active', 'color'];
}
