<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\DB;

class InventoryTransferOut extends Model
{

    

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'inventory_transfer_out';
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
    protected $fillable = ['id',
    'doc_no',
    'location_id',
    'location_destination',
    'status',
    'created_by',
    'operator',
    'publish',
    'approved_at',
    'approved_by',
    'file'];

    public function searchableAs()
    {
        return 'inventory_transfer_out';
    }

    public static function getById($id){
        $query = DB::table('inventory_transfer_out')
        ->select(
        'inventory_transfer_out.*',
        'locations.company_id AS companyID',
        'destination.name AS location_destination_name',
        'destination.alias AS location_destination_code',
        'locations.name AS location',
        'locations.address AS locationAddress',
        'locations.telp AS locationTelp',
        'companies.name AS company',
        'companies.alias AS companyCode',
        'companies.logo AS companyLogo'
        )
        ->leftJoin('locations', 'locations.id', '=', 'inventory_transfer_out.location_id')
        ->leftJoin('locations as destination', 'destination.id', '=', 'inventory_transfer_out.location_destination')
        ->leftJoin('companies', 'companies.id', '=', 'locations.company_id')
        ->where('inventory_transfer_out.id', $id)
        ->first();
        
        return $query;
        
    }
}
