<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Facades\DB;

class Dashboard extends Model
{


    public static function getCount($year = null,$location_id = null){

        $where = '';
        if($location_id){
            $where =  " AND location_id =". $location_id;
        }
        $sql = "

            SELECT
            COUNT(*) as count
            FROM purchases
            WHERE EXTRACT(YEAR from created_at) = '$year'
            $where

            UNION ALL

            SELECT
            COUNT(*) as count
            FROM purchase_requisitions
            WHERE EXTRACT(YEAR from created_at) = '$year'
            $where

            UNION ALL

            SELECT 
            COUNT(*) as count
            FROM po
            LEFT JOIN purchase_requisitions ON purchase_requisitions.id = po.purchase_id
            WHERE EXTRACT(YEAR from po.created_at) = $year
            $where
           
            UNION ALL

            SELECT
            COUNT(*) as count
            FROM lpb
            LEFT JOIN po ON po.id = lpb.po_id
            LEFT JOIN purchase_requisitions ON purchase_requisitions.id = po.purchase_id
            WHERE lpb.status != 0
            AND EXTRACT(YEAR from lpb.created_at) = $year
            $where

            UNION ALL

            SELECT
            COUNT(*) as count
            FROM spb
            WHERE spb.status != 0
            AND EXTRACT(YEAR from spb.created_at) = $year
            $where

            UNION ALL

            SELECT
            COUNT(*) as count
            FROM bpb
            WHERE bpb.status != 0
            AND po_id IS NULL
            AND EXTRACT(YEAR from bpb.created_at) = $year
            $where

            UNION ALL

            SELECT
            COUNT(*) as count
            FROM bpb
            WHERE bpb.status != 0
            AND spb_id IS NULL
            AND EXTRACT(YEAR from bpb.created_at) = $year
            $where

        ";
        return DB::select( DB::raw($sql));

    }



    public static function getStatistic($year = null,$location_id = null){

        $where = '';
        if($location_id){
            $where =  " AND location_id =". $location_id;
        }
        
        $sql = "

            SELECT 
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Jan' THEN 1 ELSE 0 END),0) AS jan,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Feb' THEN 1 ELSE 0 END),0) AS feb,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Mar' THEN 1 ELSE 0 END),0) AS mar,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Apr' THEN 1 ELSE 0 END),0) AS apr,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'May' THEN 1 ELSE 0 END),0) AS mei,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Jun' THEN 1 ELSE 0 END),0) AS jun,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Jul' THEN 1 ELSE 0 END),0) AS jul,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Aug' THEN 1 ELSE 0 END),0) AS aug,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Sep' THEN 1 ELSE 0 END),0) AS sep,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Oct' THEN 1 ELSE 0 END),0) AS oct,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Nov' THEN 1 ELSE 0 END),0) AS nov,
            COALESCE(SUM(CASE WHEN to_char(purchases.created_at,'Mon') = 'Dec' THEN 1 ELSE 0 END),0) AS dec
            FROM purchases
            WHERE EXTRACT(YEAR from created_at) = $year
            $where

            UNION ALL

            SELECT 
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Jan' THEN 1 ELSE 0 END),0) AS jan,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Feb' THEN 1 ELSE 0 END),0) AS feb,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Mar' THEN 1 ELSE 0 END),0) AS mar,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Apr' THEN 1 ELSE 0 END),0) AS apr,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'May' THEN 1 ELSE 0 END),0) AS mei,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Jun' THEN 1 ELSE 0 END),0) AS jun,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Jul' THEN 1 ELSE 0 END),0) AS jul,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Aug' THEN 1 ELSE 0 END),0) AS aug,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Sep' THEN 1 ELSE 0 END),0) AS sep,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Oct' THEN 1 ELSE 0 END),0) AS oct,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Nov' THEN 1 ELSE 0 END),0) AS nov,
            COALESCE(SUM(CASE WHEN to_char(purchase_requisitions.created_at,'Mon') = 'Dec' THEN 1 ELSE 0 END),0) AS dec
            FROM purchase_requisitions
            WHERE EXTRACT(YEAR from created_at) = $year
            $where

            UNION ALL

            SELECT 
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Jan' THEN 1 ELSE 0 END),0) AS jan,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Feb' THEN 1 ELSE 0 END),0) AS feb,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Mar' THEN 1 ELSE 0 END),0) AS mar,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Apr' THEN 1 ELSE 0 END),0) AS apr,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'May' THEN 1 ELSE 0 END),0) AS mei,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Jun' THEN 1 ELSE 0 END),0) AS jun,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Jul' THEN 1 ELSE 0 END),0) AS jul,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Aug' THEN 1 ELSE 0 END),0) AS aug,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Sep' THEN 1 ELSE 0 END),0) AS sep,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Oct' THEN 1 ELSE 0 END),0) AS oct,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Nov' THEN 1 ELSE 0 END),0) AS nov,
            COALESCE(SUM(CASE WHEN to_char(po.created_at,'Mon') = 'Dec' THEN 1 ELSE 0 END),0) AS dec
            FROM po
            LEFT JOIN purchase_requisitions ON purchase_requisitions.id = po.purchase_id
            WHERE EXTRACT(YEAR from purchase_requisitions.created_at) = $year
            $where

        ";
        return DB::select( DB::raw($sql));

    }


    public static function getCountPRByCategories()
    {
        $sql = "SELECT t1.name, t1.id, t2.num
        FROM master_items t1 
        LEFT JOIN (
                SELECT purchase_requisitions.category_id, count(purchase_requisitions.id) As num
                FROM purchase_requisitions 
                WHERE purchase_requisitions.status IN (0,2)
                GROUP BY category_id
            ) t2 ON t1.id = t2.category_id 
        ORDER BY num DESC";

        return DB::select( DB::raw($sql));
    }


    public static function getCountPOByLocation()
    {
        $sql = 'SELECT t1.name, t1.company_id, t3.name AS company, t2.num
        FROM locations t1
        LEFT OUTER JOIN 
            (SELECT purchase_requisitions.location_id, COUNT(po.id) AS num
            FROM po
            LEFT JOIN purchase_requisitions ON po.purchase_id = purchase_requisitions.id
            WHERE po.status IN (2,4,5)
            GROUP BY purchase_requisitions.location_id
            ) t2
        ON t1.id = t2.location_id
        LEFT JOIN companies t3 ON t3.id = t1.company_id 
        ORDER BY t1.name ASC';

        return DB::select( DB::raw($sql));
    }

}
