<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\DB;

class PurchaseRequisition extends Model
{
   
   /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'purchase_requisitions';
    public $timestamps = false;

    /**
    * The attributes that are mass assignable.
    *
    * @var array
    */
   protected $fillable = [
      'doc_no',
      'purchase_id',
      'created_at',
      'department_id',
      'location_id',
      'dpm_no','status',
      'category_id',
      'notes',
      'rejected_by',
      'assigned_id',
      'is_seen',
   ];


   public function scopeSearch($query, $s)
   {
      return $query->where('doc_no', 'like', '%'.$s.'%');
   }

   public static function getByID($id){

        $query = DB::table('purchase_requisitions')
        ->select('purchase_requisitions.*',
        'purchases.mr_file',
        'purchases.doc_no AS no_dpm',
        'purchases.type',
        'purchases.description AS description',
        'users.name AS created',
        'departments.name AS department',
        'projects.name AS project',
        'master_items.name AS category',
        'locations.name AS location',
        'companies.name AS company',
        'companies.alias AS company_code', 
        'companies.id AS company_id',
        'companies.address AS companyAddress',
        'companies.telp AS companyTelp',
        'companies.fax AS companyFax',
        'rejected.name AS rejected')
        ->leftJoin('purchases', 'purchases.id', '=', 'purchase_requisitions.purchase_id')
        ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
        ->leftJoin('projects', 'projects.id', '=', 'purchases.project_id')
        ->leftJoin('locations', 'locations.id', '=', 'purchases.location_id')
        ->leftJoin('master_items', 'master_items.id', '=', 'purchase_requisitions.category_id')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->leftJoin('users', 'users.id', '=', 'purchases.created_by')
        ->leftJoin('users as rejected', 'rejected.id', '=', 'purchase_requisitions.rejected_by')
        ->where('purchase_requisitions.id', $id)
        ->first();
      return $query;

   }

   public static function getItem($id){

      $query = DB::table('purchase_items')
      ->select('purchase_items.*','master_item_products.name AS product', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber','master_item_brands.name AS productBrand')
      ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
      ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
      ->where('purchase_items.pr_id', $id)
      ->orderBy('master_item_products.name','ASC')
      ->get();

      return $query;
   }
   

   public static function getProductItem($id){

      $query = DB::table('purchase_items')
      ->select('purchase_items.*','master_item_products.name AS product', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber','master_item_brands.name AS productBrand')
      ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
      ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
      ->where('purchase_items.pr_id', $id)
      ->where('purchase_items.pr_status', 1)
      ->where('purchase_items.po_status','!=', 1)
      ->orderBy('master_item_products.name','ASC')
      ->get();

      return $query;
   }

   public static function getByPOID($id){

      $query = DB::table('purchase_requisitions')
      ->select('purchase_requisitions.*','po.doc_no AS no_po','purchases.doc_no AS no_dpm','users.name AS created','departments.name AS department','locations.name AS location','companies.name AS company')
      ->leftJoin('po', 'po.purchase_id', '=', 'purchase_requisitions.id')
      ->leftJoin('purchases', 'purchases.id', '=', 'purchase_requisitions.purchase_id')
      ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
      ->leftJoin('locations', 'locations.id', '=', 'purchases.location_id')
      ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
      ->leftJoin('users', 'users.id', '=', 'purchases.created_by')
      ->where('purchase_requisitions.id', $id)
      ->first();
      return $query;
   }

   public static function getPOItem($id){

      $query = DB::table('po_items')
        ->select('po_items.*','master_item_products.name AS product','purchase_items.notes', 'purchase_items.flag', 'purchase_items.usage', 'purchase_items.needed_on_date', 'purchase_items.notes', 
        'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber','master_item_brands.name AS productBrand')
        ->leftJoin('master_item_products', 'master_item_products.id', '=', 'po_items.product_id')
        ->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
        ->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
        ->where('po_items.po_id', $id)
	->orderBy('master_item_products.name','ASC')
        ->get();
      return $query;

   }


   public static function getByDPM($id){

      $query = DB::table('purchase_requisitions')
         ->select('purchase_requisitions.*',
         'purchases.mr_file',
         'purchases.doc_no AS no_dpm',
         'users.name AS created',
         'departments.name AS department',
         'locations.name AS location',
         'companies.name AS company')
         ->leftJoin('purchases', 'purchases.id', '=', 'purchase_requisitions.purchase_id')
         ->leftJoin('departments', 'departments.id', '=', 'purchases.department_id')
         ->leftJoin('locations', 'locations.id', '=', 'purchases.location_id')
         ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
         ->leftJoin('users', 'users.id', '=', 'purchases.created_by')
         ->where('purchase_requisitions.purchase_id', $id)
         ->get();
      return $query;

   }


   public function searchableAs()
   {
       return 'purchase_requisition';
   }

   public function PurchaseRequest(){
      return $this->belongsTo('App\Models\PurchaseRequest','purchase_id');
   }

   public function category(){
      return $this->belongsTo('App\Models\MasterItem','category_id');
   }

   public function purchaser(){
      return $this->belongsTo('App\Models\User','assigned_id');
   }

   public function creator(){
      return $this->belongsTo('App\User','created_by');
   }

   public function department(){
      return $this->belongsTo('App\Models\Department','department_id');
   }

   public function project(){
      return $this->belongsTo('App\Models\Project','project_id');
   }

   public function PurchaseRequestItem(){
      return $this->hasMany('App\Models\PurchaseRequestItem','pr_id');
   }

   public function location(){
      return $this->belongsTo('App\Models\Workarea','location_id');
   }

}
