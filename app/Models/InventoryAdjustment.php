<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class InventoryAdjustment extends Model
{

    

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'inventory_adjustments';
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
    protected $fillable = ['inventory_id', 'doc_no','reason','operator','qty_fisik','status','created_by','file','publish'];

    public function searchableAs()
    {
        return 'inventory_adjustments';
    }

    public function inventory(){
        return $this->hasOne(Inventory::class,'id','inventory_id');
     }
  

}
