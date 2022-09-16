<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PurchaseRequestItem extends Model
{
     /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'purchase_items';
    protected $dateFormat = 'Y-m-d H:i:sO';
    public $timestamps = false;
    
    /**
    * The attributes that are mass assignable.
    *
    * @var array
    */
   protected $fillable = ['purchase_id', 'measure','product_id','usage','flag','needed_on_date','notes','position','last_approved','last_approved_at','qty','qty_parsial','reason','status','last_updated','step','pr_status','pr_id','po_status'];
   

   public static function getItem($id){

      $query = DB::table('purchase_items')
      ->select('purchase_items.*','master_item_products.name AS product', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber','master_item_brands.name AS productBrand')
      ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
      ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
      ->where('purchase_items.pr_id', $id)
      ->where('purchase_items.pr_status',1)
      ->get();

      return $query;
   }


   public function PurchaseRequest(){
      return $this->belongsTo('App\Models\PurchaseRequest','id');
   }

   public function PurchaseRequestion(){
      return $this->belongsTo('App\Models\PurchaseRequestion','id');
   }

   public function product(){
      return $this->belongsTo('App\Models\MasterItemProduct','product_id');
   }

}
