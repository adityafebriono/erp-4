<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\DB;

class InventoryTtb extends Model
{

    

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'inventory_ttbs';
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
    protected $fillable = ['id','doc_no','department_id','received','location_id','status','created_by','operator','file','publish','coa','is_local','date_transaction','project_id'];

    public function searchableAs()
    {
        return 'inventory_ttbs';
    }

    public function location(){
        return $this->belongsTo(Workarea::class,'location_id');
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id');
    }

     
    public function project(){
        return $this->belongsTo('App\Models\Project','project_id');
    }

    public function cost_center(){
        return $this->belongsTo(CostCentre::class,'coa','code');
    }

    public static function getById($id){
        $query = DB::table('inventory_ttbs')
        ->select(
        'inventory_ttbs.*',
        'departments.name AS department',
        'projects.name AS project',
        'locations.name AS location',
        'locations.address AS locationAddress',
        'locations.telp AS locationTelp',
        'companies.name AS company',
        'companies.logo AS companyLogo',
        'companies.fax AS companyFax',
        'companies.address AS companyAddress',  
        'companies.telp AS companyTelp'
        )
        ->leftJoin('departments', 'departments.id', '=', 'inventory_ttbs.department_id')
        ->leftJoin('projects', 'projects.id', '=', 'inventory_ttbs.project_id')
        ->leftJoin('locations', 'locations.id', '=', 'inventory_ttbs.location_id')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->where('inventory_ttbs.id', $id)
        ->first();
        
        return $query;
        
    }
}
