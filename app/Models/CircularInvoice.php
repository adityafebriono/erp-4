<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Auth;

class CircularInvoices extends Model
{

   protected $table = 'circural_invoices';

   protected $guarded    = ['id'];

   public function scopeSearch($query, $s)
   {
      return $query->where('doc_no', 'like', '%'.$s.'%');
   }

   public static function getData($request, $user = null)
   {
      $query = DB::table('circural_invoices')
      ->select(
        'circural_invoices.doc_no as no_si',
        'po.doc_no as no_po',
        'users.name AS created'
      )

      ->leftJoin('users', 'users.id', '=', 'circural_invoices.created_by')
      ->leftJoin('po', 'po.id', '=', 'circural_invoices.po_id')

      ->when(!empty($user), function ($query) use ($user) {
         return $query->where('circural_invoices.created_by', $user);
      })

      ->get();

      return $query;
   } 

}
