<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpbKoli extends Model
{
     /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'spb_kolis';
    protected $dateFormat = 'Y-m-d H:i:sO';
    public $timestamps = false;
    
    /**
    * The attributes that are mass assignable.
    *
    * @var array
    */
   protected $fillable = ['spb_item_id','nomor','qty','qty_parsial','bpb_status','status','status_insurance_cargo','status_insurance_unit','spb_id','lpb_id','annotation','pr_item'];

   public function Spb(){
      return $this->belongsTo('App\Models\Spb','id');
   }
  
}
