<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\DB;

class MasterItemProduct extends Model
{

    // 

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'master_item_products';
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
    protected $fillable = ['name', 'status','category_id','item_id','code','part_number','description','satuan','brand_id','measure_id','created_by','updated_by','publish','flag'];

    public function searchableAs()
    {
        return 'products';
    }


    public static function cekProductName($name, $part_number = null, $measure_id, $item_id, $id = null){

        $query = DB::table('master_item_products')
        ->select('id')
        ->where('item_id', $item_id)
        ->where('measure_id',  $measure_id)
        ->when(!is_null($part_number), function ($query) use ($part_number) {
           return $query->where('part_number', $part_number);
        })
        ->where('name', $name)
        ->where('publish',1)
        ->when(!is_null($id), function ($query) use ($id) {
            return $query->where('id','!=',$id);
        })
        ->get();
  
        return $query;
     }
     

     public function brand(){
        return $this->belongsTo('App\Models\MasterBrand','brand_id');
     }

}
