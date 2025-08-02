<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\RecepcionChecklistItemModel;

class RecepcionChecklistCategoriaModel extends Model
{
    use HasFactory;
    protected $table = 'carmaint_garage.ga_recepcion_checklist_categoria';
    protected $primaryKey = 'recepcion_checklist_categoria_id';

    const CREATED_AT = 'registro_fecha';
    const UPDATED_AT = null;
 
    
    public function getItem() {

        $item = RecepcionChecklistItemModel::where('recepcion_checklist_categoria_id', '=', $this->recepcion_checklist_categoria_id)->get();
        $this->item = $item;

    }
}
