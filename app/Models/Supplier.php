<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Supplier extends Model
{
    
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'suppliers';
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
    protected $fillable = [
        'name',
        'is_ppn',
        'payment_term',
        'is_block',
        'block_reason',
        'address',
        'status',
        'created_by',
        'updated_by',
        'npwp',
        'nib',
        'pkp',
        'surat_agent',
        'currency',
        'payment_method_id'
    ];

    public function searchableAs()
    {
        return 'suppliers';
    }

    
}
