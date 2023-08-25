<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\DB;

class Spb extends Model
{

   
   /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'spb';

    /**
    * The attributes that are mass assignable.
    *
    * @var array
    */
   protected $fillable = [
      'doc_no','dpm_no',
      'location_id','delivered_by','delivered_pic','delivered_pic_telp','created_by','received_pic','received_pic_telp','status','notes','lpb_id','type','checker','checker_sign','operator','operator_sign','publish',
      'date_transaction'
   ];

   public function scopeSearch($query, $s)
   {
      return $query->where('doc_no', 'ilike', '%'.$s.'%');
   }

   public static function getByID($id){

      $query = DB::table('spb')
      ->select('spb.*',
         'expeditions.name AS expedition','expeditions.address AS expeditionAddress',
         'expeditions.pic AS expeditionPIC','expeditions.email AS expeditionEmail',
         'users.name AS created','locations.id AS locationID','locations.alias AS locationCode','companies.alias AS companyCode',
         'locations.address AS locationAddress','locations.telp AS locationTelp','locations.name AS locationName',
         'companies.name AS companyName','companies.fax AS companyFax','companies.address AS companyAddress','companies.telp AS companyTelp',
         'companies.stempel AS companyStempel'
        )
      ->leftJoin('expeditions', 'expeditions.id', '=', 'spb.delivered_by')
      ->leftJoin('locations', 'locations.id', '=', 'spb.location_id')
      ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
      ->leftJoin('users', 'users.id', '=', 'spb.created_by')
      ->where('spb.id', $id)
      ->first();

      return $query;

   }


   public static function getByLPB($id){
      $query = DB::table('spb')
      ->select('spb.*','users.name AS created','locations.id AS locationID','locations.alias AS locationCode','companies.alias AS companyCode')
      ->leftJoin('locations', 'locations.id', '=', 'spb.location_id')
      ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
      ->leftJoin('users', 'users.id', '=', 'spb.created_by')
      ->where('spb.lpb_id', $id)
      ->get();

      return $query;

   }


   public static function getByLPBItem($id){
      $query = DB::table('spb_kolis')
      ->select('spb.doc_no','spb.created_at','spb.type',
      'spb_kolis.*','users.name AS created','locations.id AS locationID',
      'locations.alias AS locationCode','companies.alias AS companyCode')
      ->leftJoin('spb', 'spb.id', '=', 'spb_kolis.spb_id')
      ->leftJoin('locations', 'locations.id', '=', 'spb.location_id')
      ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
      ->leftJoin('users', 'users.id', '=', 'spb.created_by')
      ->whereIn('spb_kolis.lpb_id', $id)
      ->get();

      return $query;

   }

   public static function getProductItem($id){

      $query = DB::table('spb_kolis')
        ->select(DB::raw('cast(spb_kolis.no AS INT) as no_koli'),
        'spb_kolis.id AS idKoli',
        'spb_kolis.qty AS qtyKoli',
        'spb_kolis.uuid AS uuid',
        'spb_kolis.annotation',
        'suppliers.name AS supplier',
        'po.doc_no AS noPO',
        'purchase_requisitions.dpm_no AS noDPM',
        'lpb.doc_no AS noLPB',
        'lpb_items.qty AS qty',
        'po_items.price as price','po_items.discount AS price_discount',
        'master_item_products.name AS product', 'master_item_products.id AS productID',
        'departments.name AS department',
        'po_items.specification',
        'suppliers.id AS supplierID',
        'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber', 'master_item_brands.name AS productBrand',  'po_items.measure', 'spb.location_id as locationID')
        ->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
        ->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
        ->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
        ->leftJoin('lpb', 'lpb_items.lpb_id', '=', 'lpb.id')
        ->leftJoin('po', 'po_items.po_id', '=', 'po.id')
        ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
        ->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
	     ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
        ->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
        ->leftJoin('spb','spb.id','=','spb_kolis.spb_id')
        ->where('spb_kolis.spb_id', $id)
        ->orderBy('no_koli', 'ASC')
        ->get();
      return $query;

   }

   public static function getBPBItem($id){

      $query = DB::table('spb_kolis')
        ->select(
        DB::raw('cast(spb_kolis.no AS INT) as no_koli'),
         'spb_kolis.id AS idKoli', 'spb_kolis.qty AS qtyKoli',
         'spb_kolis.annotation',
         'spb_kolis.qty_parsial',
         'spb_kolis.uuid AS uuid',
         'spb_kolis.bpb_status',
         'spb_kolis.pr_item_id',
         'suppliers.name AS supplier',
         'po.doc_no AS noPO',
         'purchase_requisitions.dpm_no AS noDPM',
         'po_items.price as price',
         'po_items.price_discount AS price_after_discount',
         'po_items.discount AS price_discount',
         'master_item_products.name AS product', 
         'master_item_products.id AS productID',
         'po_items.specification',
         'po_items.measure',
         'measures.name AS measureInventory',
         'master_item_products.code AS productCode', 
         'master_item_products.conversion AS productConversion', 
         'master_item_products.measure_inventory AS productMeasure',  
         'master_item_products.part_number AS productPartNumber', 
         'master_item_brands.name AS productBrand'
        )
        ->leftJoin('po_items', 'po_items.pr_item_id', '=', 'spb_kolis.pr_item_id')
        ->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
        ->leftJoin('po', 'po_items.po_id', '=', 'po.id')
        ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'po_items.product_id')
        ->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
        ->leftJoin('measures', 'measures.id', '=', 'master_item_products.measure_inventory')
	     ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
        ->where('spb_kolis.spb_id', $id)
        ->whereIn('spb_kolis.bpb_status', [0,2])
        ->orderBy('no_koli', 'ASC')
        ->get();
      return $query;

   }


   public static function getInsuranceItem($id,$type){

      $query = DB::table('spb_kolis')
        ->select(
        'spb_kolis.uuid AS uuid',
        'spb_kolis.id AS idKoli',
        'spb_kolis.no AS noKoli',
        'spb_kolis.qty AS qtyKoli',
        'spb_kolis.annotation',
        'suppliers.name AS supplier',
        'po.doc_no AS noPO',
        'purchase_requisitions.dpm_no AS noDPM',
        'lpb_items.qty AS qty',
        'po_items.price as price',
        'master_item_products.name AS product', 'master_item_products.id AS productID',
        'departments.name AS department','purchase_items.notes',
        'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber', 'master_item_brands.name AS productBrand',  'po_items.measure')
        ->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
        ->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
        ->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
        ->leftJoin('po', 'po_items.po_id', '=', 'po.id')
        ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
        ->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
	     ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
        ->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
        ->where('spb_kolis.spb_id', $id)
        ->where('spb_kolis.status_insurance_'.$type, 0)
        ->orderBy('spb_kolis.no', 'ASC')
        ->get();
      return $query;

   }

   public static function getInsuranceUnitItem($id){

      $query = DB::table('spb_kolis')
        ->select('spb_kolis.*',
        'suppliers.name AS supplier',
        'po.doc_no AS noPO',
        'purchase_requisitions.dpm_no AS noDPM',
        'lpb_items.qty AS qty',
        'po_items.price as price',
        'master_item_products.name AS product', 'master_item_products.id AS productID',
        'departments.name AS department', 'purchase_items.notes',
        'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber', 'master_item_brands.name AS productBrand',  'po_items.measure')
        ->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
        ->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
        ->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
        ->leftJoin('po', 'po_items.po_id', '=', 'po.id')
        ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
        ->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
	     ->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
        ->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
        ->where('spb_kolis.spb_id', $id)
        ->get();
      return $query;

   }

   public static function gethistory($id){
      $query =  DB::table('spb_histories')
      ->select('spb_histories.*','users.name AS employee')
      ->leftJoin('users', 'users.id', '=', 'spb_histories.user_id')
      ->where('spb_histories.spb_id', $id)
      ->orderBy('spb_histories.created_at', 'DESC')
      ->get();
      return $query;
   }


   public function searchableAs()
   {
       return 'spb';
   }

   public function SpbKoli(){
      return $this->hasMany('App\Models\SpbKoli','spb_id');
   }

}
