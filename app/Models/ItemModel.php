<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_manager.ge_item';
    protected $primaryKey = 'item_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
    
}
