<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class InventoryWriteOff extends Model
{

    

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'inventory_writeoffs';
    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'id';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['inventory_id','reason','doc_no','created_by','operator','file','publish'];

    public function searchableAs()
    {
        return 'inventory_writeoffs';
    }

}
