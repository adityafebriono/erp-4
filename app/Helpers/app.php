<?php

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\User;

function getStatusDPM($status, $raw = null, $hold = null)
{
	if ($status == 1) {
		if ($raw == null) {
			if($hold == 3) return "<span class='badge badge-warning'>Hold DPM</span>";
			else  return "<span class='badge badge-info'>On Progress Approval</span>";
		} else {
			if($hold == 3) return "Hold DPM";
			else return "On Progress Approval";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Rejected</span>";
		} else {
			return "Rejected";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Cancel</span>";
		} else {
			return "Cancel";
		}
	} else if ($status == 4) {
		if ($raw == null) {
			return "<span class='badge badge-info'>PR Issued</span>";
		} else {
			return "PR Issued";
		}
	} else if ($status == 5) {
		if ($raw == null) {
			return "<span class='badge badge-success'>PO Issued</span>";
		} else {
			return "PO Issued";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Draft</span>";
		} else {
			return "Draft";
		}
	}
}


function getStatusItemDPM($status, $statusPR = null, $statusPO = null, $parsial = null, $statusDPM = null, $typeDPM =null, $raw = null)
{
	if ($status == 1) {
		if ($statusDPM == 3 ) {
			if ($raw == null) return "<span class='badge badge-warning'>Hold</span>";
			else return "Hold";
		}
		else {
			if ($raw == null)return "<span class='badge badge-info'>On Progress Approval</span>";
		 	else return "On Progress";
		}
	} else if ($status == 2) {
		if ($raw == null) return "<span class='badge badge-danger'>Rejected</span>";
		else return "Rejected";
	} else if ($status == 3) {
		if ($raw == null)return "<span class='badge badge-danger'>Cancel</span>";
		else return "Cancel";
	} else if ($status == 4) {
		if ($statusPR == 1 && $statusPO == 0) {
			if ($raw == null) return "<span class='badge badge-primary'>PR Issued</span>";
			else return "PR Issued";
		}
		if ($statusPR == 1 && $statusPO == 1) {
			if ($raw == null) return "<span class='badge badge-success'>".strtoupper($typeDPM)." Issued</span>";
			else return strtoupper($typeDPM)." Issued";
		}
		if ($statusPR == 1 && $statusPO == 2) {
			if ($raw == null)return "<span class='badge badge-purple'>PR Parsial</span>";
			else return "PR Parsial";
		}
		if ($statusPR == 1 && $statusPO == 3) {
			if ($parsial == 0) {
				if ($raw == null) return "<span class='badge badge-primary'>PR Closed</span>";
				else return "PR Closed";
			} else {
				if ($raw == null) return "<span class='badge badge-success'>PO Issued</span>";
				else return "PO Issued";
			}
		}
	} else if ($status == 5) {
		if ($raw == null) return "<span class='badge badge-success'>PO Issued</span>";
		else return "PO Issued";
	} else {
		if ($raw == null)  return "<span class='badge badge-warning'>Draft</span>";
	 	else return "Draft";
	}
}



function getStatusItemExportDPM($status, $statusPR = null, $statusPO = null, $parsial = null, $lpb_status = null, $lpb_parsial = null, $spb_status = null, $bpb_status = null)
{
	if ($status == 1) {
		return "On Progress";
	} else if ($status == 2) {
		return "Rejected";
	} else if ($status == 3) {
		return "Cancel";
	} else if ($status == 4) {
		if ($statusPR == 1 && $statusPO == 0) {
			return "PR Issued";
		}
		if ($statusPR == 1 && $statusPO == 1) {
			if ($lpb_status == 1) {
				if ($spb_status == 1 && $bpb_status == 1) {
					return "SPB Issued";
				} else if ($spb_status == 1 && $bpb_status == 2) {
					return "BPB Parsial";
				} else if ($spb_status == 1 && $bpb_status == 3) {
					return "BPB Done";
				} else {
					return "LPB Issued";
				}
			} else if ($lpb_status == 2) {
				return "LPB Parsial";
			} else {
				return "PO Issued";
			}
		}
		if ($statusPR == 1 && $statusPO == 2) {
			return "PR Parsial";
		}
		if ($statusPR == 1 && $statusPO == 3) {
			if ($parsial == 0) {
				return "PR Closed";
			} else {
				return "PO Issued";
			}
		}
	} else {
		return "Draft";
	}
}

function getStatusItemPR($statusPR, $statusPO, $parsial, $type = null, $raw = null)
{
	if ($type == 'po') {
		if ($statusPR == 1 && $statusPO == 0) {
			if ($raw == null) {
				return "<span class='badge badge-primary'>Belum PO</span>";
			} else {
				return "Belum PO";
			}
		}
		if ($statusPR == 1 && $statusPO == 1) {
			if ($raw == null) {
				return "<span class='badge badge-success'>Sudah PO</span>";
			} else {
				return "Sudah PO";
			}
		}
		if ($statusPR == 1 && $statusPO == 2) {
			if ($raw == null) {
				return "<span class='badge badge-primary'>Parsial PO</span>";
			} else {
				return "Parsial PO";
			}
		}
		if ($statusPR == 1 && $statusPO == 3) {
			if ($parsial == 0) {
				if ($raw == null) {
					return "<span class='badge badge-danger'>Closed</span>";
				} else {
					return "Closed";
				}
			} else {
				if ($raw == null) {
					return "<span class='badge badge-primary'>Sudah PO Parsial</span>";
				} else {
					return "Sudah PO Parsial";
				}
			}
		}

	}else{

		if ($type == 'im') {
			if ($raw == null) {
				return "<span class='badge badge-primary'>IM</span>";
			} else {
				return "IM";
			}
		}
		if ($statusPR == 1 && $statusPO == 1) {
			if ($raw == null) {
				return "<span class='badge badge-success'>Petty Cash</span>";
			} else {
				return "Petty Cash";
			}
		}
	}
}

function getStatusPR($status, $raw = null)
{
	if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-info'>On Progress</span>";
		} else {
			return "On Progress";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-primary'>PR Parsial</span>";
		} else {
			return "PR Parsial";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-purple'>Revisi</span>";
		} else {
			return "Revisi";
		}
	} else if ($status == 4) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Done</span>";
		} else {
			return "Done";
		}
	} else if ($status == 5) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Closed</span>";
		} else {
			return "Closed";
		}
	}else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Elevated to PO</span>";
		} else {
			return "Elevated to PO";
		}
	}
}

function getStatusPO($status, $raw = null)
{
	if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-info'>On Progress</span>";
		} else {
			return "On Progress";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-warning'>PO Issued</span>";
		} else {
			return "PO Issued";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-purple'>Perbaikan</span>";
		} else {
			return "Perbaikan";
		}
	} else if ($status == 4) {
		if ($raw == null) {
			return "<span class='badge badge-primary'>LPB Parsial</span>";
		} else {
			return "LPB Parsial";
		}
	} else if ($status == 5) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Done</span>";
		} else {
			return "Done";
		}
	} else if ($status == 6) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Cancel</span>";
		} else {
			return "Cancel";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Draft</span>";
		} else {
			return "Draft";
		}
	}
}

function getStatusTransferInventory($status, $raw = null)
{
	if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-primary'>Menunggu Approval</span>";
		} else {
			return "Menunggu Approval";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Disetujui</span>";
		} else {
			return "Disetujui";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-info'>Diterima</span>";
		} else {
			return "Diterima";
		}
	} else if ($status == 4) {
		if ($raw == null) {
			return "<span class='badge' style='background: #a207ff;color:#fff'>Parsial</span>";
		} else {
			return "Parsial";
		}
	} else if ($status == 5) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Selesai</span>";
		} else {
			return "Ditolak";
		}
	} else if ($status == 6) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Ditolak</span>";
		} else {
			return "Ditolak";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Draft</span>";
		} else {
			return "Draft";
		}
	}
}

function getStatusSPB($status, $raw = null)
{
	if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-info'>Published</span>";
		} else {
			return "Published";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge' style='background: #f5ab35;color:#fff'>BPB Parsial</span>";
		} else {
			return "BPB Parsial";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-success'>BPB Done</span>";
		} else {
			return "BPB Done";
		}
	} else if ($status == 4) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Reversal</span>";
		} else {
			return "Reversal";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Draft</span>";
		} else {
			return "Draft";
		}
	}
}


function getStatusPOLPB($status, $raw = null)
{
	if ($status == 4) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Parsial</span>";
		} else {
			return "Parsial";
		}
	} else {
		return '';
	}
}

function getStatusPOArray($status)
{


	$value = '';
	if ($status == 1) {
		$value .= "<span class='mr-2'>On Progress</span>";
	} else if ($status == 2) {
		$value .= "<span class='mr-2'>PO Issued</span>";
	} else if ($status == 3) {
		$value .= "<span class='mr-2'>Perbaikan</span>";
	} else if ($status == 4) {
		$value .= "<span class='mr-2'>Parsial</span>";
	} else if ($status == 5) {
		$value .= "<span class='mr-2'>Done</span>";
	} else {
		$value .= "<span class='mr-2'>Draft</span>";
	}
	return $value;
}


function getStatusData($status, $raw = null)
{
	if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-info'>Published</span>";
		} else {
			return "Published";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Done</span>";
		} else {
			return "Done";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Draft</span>";
		} else {
			return "Draft";
		}
	}
}


function getStatusDataTTB($status, $raw = null)
{
	if ($status == 1) {
		if ($raw == null)  return "<span class='badge badge-info'>Published</span>";
		else return "Published";
	} else if ($status == 2) {
		if ($raw == null)  return "<span class='badge badge-danger'>Reversal</span>";
		else return "Reversal";
	} else {
		if ($raw == null) return "<span class='badge badge-warning'>Draft</span>";
		else return "Draft";
	}
}

function getStatusDataROT($status, $raw = null)
{
	if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-info'>Menunggu Pembuatan RIN </span>";
		} else {
			return "Menunggu Pembuatan RIN";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Return Out Parsial</span>";
		} else {
			return "Return Out Parsial";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Done</span>";
		} else {
			return "Done";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Draft</span>";
		} else {
			return "Draft";
		}
	}
}

function getStatusDataRIN($status, $raw = null)
{
	if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-info'>Menunggu Approval Site</span>";
		} else {
			return "Menunggu Approval Site";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Parsial RIN</span>";
		} else {
			return "Parsial RIN";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Done</span>";
		} else {
			return "Done";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Draft</span>";
		} else {
			return "Draft";
		}
	}
}



function getNotifications($user_id)
{
	$query = DB::table('notifications')
		->select('*')
		->where('user_id', $user_id)
		->where('status', 0)
		->orderBy('created_at','DESC')
		->get();
	return $query;
}

function getApprovalLogistic($location, $step)
{
	$approval = DB::table('approval_logistics')
		->select('users.email', 'users.name', 'users.notification_email', 'approval_logistics.user_id')
		->leftJoin('users', 'users.id', '=', 'approval_logistics.user_id')
		->where('approval_logistics.location_id', $location)
		->where('approval_logistics.step', $step)
		->first();
	return $approval;
}


function getApprovalPurchasing($company, $step)
{
	$approval = DB::table('approval_purchasings')
		->select('users.email', 'users.name', 'users.notification_email', 'approval_purchasings.user_id')
		->leftJoin('users', 'users.id', '=', 'approval_purchasings.user_id')
		->where('approval_purchasings.company_id', $company)
		->where('approval_purchasings.step', $step)
		->first();
	return $approval;
}


function getDPMLog($id)
{
	$query = DB::table('purchase_notes')
		->select('pr_item_id')
		->where('pr_item_id', $id)
		->where('message', '!=', '')
		->get()
		->count();
	return $query;
}

function getPurchaser()
{
	$users = DB::table('users')->where('type', 4)->where('data_access', NULL)->get();
	return $users;
}

function getAdminPurchasing()
{
	$users = DB::table('users')->where('type', 4)->where('data_access', 1)->get();
	return $users;
}

function getAllApprovalPurchasing($company)
{
	$approval = DB::table('approval_purchasings')
		->select('users.id AS user_id', 'users.email', 'approval_purchasings.*')
		->leftJoin('users', 'users.id', '=', 'approval_purchasings.user_id')
		->where('approval_purchasings.company_id', $company)
		->get();
	return $approval;
}

function getAllApprovalLogistic($location)
{
	$approval = DB::table('approval_logistics')
		->select('users.id AS user_id', 'users.email', 'users.name')
		->leftJoin('users', 'users.id', '=', 'approval_logistics.user_id')
		->where('approval_logistics.location_id', $location)
		->get();
	return $approval;
}

function getNextApprovalDPM($location, $step)
{
	$approval = DB::table('approval_logistics')
		->select('users.name')
		->leftJoin('users', 'users.id', '=', 'approval_logistics.user_id')
		->where('approval_logistics.location_id', $location)
		->where('approval_logistics.step', $step)
		->first();
	if ($approval) {
		return $approval->name;
	}
}


function getUserByID($id)
{
	$users = DB::table('users')
		->select('users.*')
		->where('id', $id)
		->first();
	if ($users) {
		return $users->name;
	} else {
		return "-";
	}
}


function getProductType($code)
{
	$query = DB::table('master_item_types')
		->select('code')
		->where('product_id', $code)
		->get()->toArray();
	if ($query) {
		$output = array_map(function ($object) {
			return $object->code;
		}, $query);
		$code = implode(', ', $output);
		return $code;
	} else {
		return "-";
	}
}


function getDataByID($table, $id)
{
	$data = DB::table($table)
		->select('*')
		->where('id', $id)
		->first();
	return $data;
}


function checkParsialPR($pr_id){
	$data = DB::table('purchase_items')
	->select('*')
	->where('pr_status', 1)
	->where('pr_id', $pr_id)
	->whereIn('po_status', [0,2])
	->get();
	
	if(count($data)) return true;
	else return false;
}


function getDataByIDParam($table, $param, $value)
{
	$data = DB::table($table)
		->select('*')
		->where($param, $value)
		->first();
	return $data;
}


function getDataWhereIn($table, $param, $value)
{
	$data = DB::table($table)
		->select('*')
		->whereIn($param, $value)
		->get();
	return $data;
}

function getDPMItemCategory($id)
{
	$query = DB::table('purchase_items')
		->select('master_items.name')
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
		->leftJoin('master_items', 'master_item_products.item_id', '=', 'master_items.id')
		->where('purchase_items.purchase_id', $id)
		->get();
	if ($query) {
		$cat = [];
		foreach ($query as $val) {
			$cat[] = $val->name;
		}
		$code = implode(', ', array_unique($cat));
		return $code;
	} else {
		return "-";
	}
}

function getDataUsersByID($id)
{
	$data = DB::table('users')
		->select('*')
		->whereIn('id', $id)
		->get();
	return $data;
}

function getPRItem($id)
{

	$query = DB::table('purchase_items')
		->select('purchase_items.*', 
		'users.name AS purchaser',
		'master_item_products.name AS product', 
		'master_item_products.code AS productCode',
		'master_item_products.part_number AS productPartNumber', 
		'master_item_brands.name AS productBrand')
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
		->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
		->leftJoin('users', 'users.id', '=', 'purchase_items.assigned_id')
		->where('purchase_items.pr_id', $id)
		->where('purchase_items.pr_status', 1)
        ->orderBy('id','ASC')
		->get();

	return $query;
}

function getPOItem($id)
{

	$query = DB::table('po_items')
		->select('po_items.*', 'purchase_items.qty_parsial', 'purchase_items.qty AS qty_pr', 'purchase_items.po_status', 'master_item_products.name AS product', 'master_item_products.code AS productCode', 'master_item_products.part_number AS productPartNumber', 'master_item_brands.name AS productBrand')
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'po_items.product_id')
		->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
		->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
		->where('po_items.po_id', $id)
        ->orderBy('pr_item_id','ASC')
		->get();
	return $query;
}


function getLPBItem($id)
{
	$query = DB::table('lpb_items')
		->select(
			'lpb_items.*',
			'po_items.qty as qtyPO',
			'po_items.price as price',
			'master_item_products.name AS product',
			'po_items.specification',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'po_items.measure',
			'master_item_brands.name AS productBrand',
			'lpb.location_id'
		)
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
		->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
		->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
		->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
		->leftJoin('lpb', 'lpb.id', '=', 'lpb_items.lpb_id')
		->where('lpb_items.lpb_id', $id)
		->where('lpb_items.status', 1)
        ->orderBy('po_item_id','ASC')
		->get();
	return $query;
}

function getLPBbySPBID($ids)
{
	$query = DB::table('lpb')
		->select('lpb.doc_no', 'po.doc_no AS po_no', 'purchase_requisitions.doc_no as pr_no', 'purchase_requisitions.dpm_no as dpm_no')
		->leftJoin('po', 'po.id', '=', 'lpb.po_id')
		->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
		->whereIn('lpb.id', $ids)
		->get();
	return $query;
}


function getSPBItem($id)
{
	$query = DB::table('spb')
		->select(
			'spb.*',
			'lpb_items.product_id',
			'lpb_items.qty',
			'po_items.measure',
			'po_items.qty as qtyPO',
			'po_items.price as price',
			'master_item_products.name AS product',
			'po_items.specification',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'master_item_brands.name AS productBrand'
		)
		->leftJoin('spb_kolis', 'spb.id', '=', 'spb_kolis.spb_id')
		->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
		->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
		->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
		->leftJoin('master_item_brands', 'master_item_products.brand_id', '=', 'master_item_brands.id')
		->where('spb_kolis.spb_id', $id)
		->where('spb_kolis.status', 1)
		->get();
	return $query;
}



function getItemSPB($id)
{
	$query = DB::table('spb_kolis')
		->select(
			'spb_kolis.*',
			'suppliers.name AS supplier',
			'po.doc_no AS noPO',
			'purchase_requisitions.dpm_no AS noDPM',
			'departments.name AS department',
			'lpb_items.qty AS qtyLpb',
			'master_item_products.id AS productID',
			'po_items.qty as qtyPO',
			'po_items.price as price',
			'master_item_products.name AS product',
			'po_items.specification',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'master_item_brands.name AS productBrand',
			'po_items.measure'
		)
		->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
		->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
		->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
		->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
		->leftJoin('po', 'po_items.po_id', '=', 'po.id')
		->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
		->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
		->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
		->where('spb_kolis.lpb_id', $id)
		->get();
	return $query;
}

function getPRWithLPBisPublish($doc_no)
{

	$query =  DB::table('purchase_requisitions')
		->select('purchase_requisitions.id', 'lpb.status as lpb_status')
		->leftJoin('po', 'po.purchase_id', '=', 'purchase_requisitions.id')
		->leftJoin('lpb', 'lpb.id', '=', 'po.id')
		//->distinct('purchase_requisitions.id')
		->where('purchase_requisitions.doc_no', $doc_no)
		->first();

	return $query;
}


function getSPBKoli($id)
{

	$query = DB::table('spb_kolis')
		->select(
			'spb_kolis.id AS idKoli',
			'spb_kolis.qty AS qtyKoli',
			'spb_kolis.annotation',
			'suppliers.name AS supplier',
			'po.doc_no AS noPO',
			'purchase_requisitions.dpm_no AS noDPM',
			'lpb.doc_no AS noLPB',
			'lpb_items.qty AS qty',
			'po_items.price as price',
			'master_item_products.name AS product',
			'master_item_products.id AS productID',
			'departments.name AS department',
			'po_items.specification',
			'suppliers.id AS supplierID',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'master_item_brands.name AS productBrand',
			'po_items.measure'
		)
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
		->where('spb_kolis.spb_id', $id)
		->orderBy('spb_kolis.no', 'ASC')
		->get();
	return $query;
}


function getKoli($id)
{

	$query = DB::table('spb_kolis')
		->where('spb_item_id', $id)
		->orderBy('no', 'ASC')
		->get();
	return $query;
}


function getItemBPB($id)
{
	$query = DB::table('bpb_items')
		->select(
			'spb_kolis.*',
			'po.doc_no AS noPO',
			'purchase_requisitions.dpm_no AS noDPM',
			'lpb_items.qty AS qty',
			'master_item_products.id AS productID',
			'po_items.qty as qtyPO',
			'po_items.price as price',
			'master_item_products.name AS product',
			'po_items.specification',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'master_item_brands.name AS productBrand',
			'po_items.measure'
		)
		->leftJoin('spb_kolis', 'spb_kolis.id', '=', 'bpb_items.spb_item_id')
		->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
		->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
		->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
		->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
		->leftJoin('po', 'po_items.po_id', '=', 'po.id')
		->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
		->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
		->leftJoin('departments', 'departments.id', '=', 'purchase_requisitions.department_id')
		->where('bpb_items.bpb_id', $id)
		->get();
	return $query;
}


function getBPBKoli($id)
{

	$query = DB::table('bpb_items')
		->select(
			'bpb_items.*',
			'spb_kolis.id AS idKoli',
			'spb_kolis.qty AS qtyKoli',
			'spb_kolis.annotation',
			'po.doc_no AS noPO',
			'purchase_requisitions.doc_no AS noPR',
			'purchase_requisitions.dpm_no AS noDPM',
			'spb.doc_no AS noSPB',
			'lpb.doc_no AS noLPB',
			'master_item_products.id AS product_id',
			'master_item_products.name AS product',
			'po_items.specification',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'master_item_brands.name AS productBrand',
			'po_items.measure'
		)
		->leftJoin('spb_kolis', 'bpb_items.spb_item_id', '=', 'spb_kolis.id')
		->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
		->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
		->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
		->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
		->leftJoin('po', 'po_items.po_id', '=', 'po.id')
		->leftJoin('lpb', 'lpb_items.lpb_id', '=', 'lpb.id')
		->leftJoin('spb', 'spb_kolis.spb_id', '=', 'spb.id')
		->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
		->where('bpb_items.bpb_id', $id)
		->orderBy('spb_kolis.no', 'ASC')
		->get();
	return $query;
}

function getSPBInsurance($id, $type)
{

	$query = DB::table('spb_kolis')
		->select(
			'spb_kolis.id AS idKoli',
			'spb_kolis.qty AS qtyKoli',
			'spb_kolis.annotation',
			'suppliers.name AS supplier',
			'po.doc_no AS noPO',
			'purchase_requisitions.dpm_no AS noDPM',
			'lpb.doc_no AS noLPB',
			'lpb_items.qty AS qty',
			'po_items.price as price',
			'master_item_products.name AS product',
			'master_item_products.id AS productID',
			'departments.name AS department',
			'po_items.specification',
			'suppliers.id AS supplierID',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'master_item_brands.name AS productBrand',
			'po_items.measure'
		)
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
		->where('spb_kolis.spb_id', $id)
		->where('spb_kolis.status_insurance_' . $type, 0)
		->orderBy('spb_kolis.no', 'ASC')
		->get();
	return $query;
}

function getSupplierByLPB($id)
{
	$id = explode(',', $id);
	$query = DB::table('suppliers')
		->select(
			'suppliers.*',
			'supplier_contacts.name AS supplierPIC',
			'supplier_contacts.telp AS supplierTelp',
			'supplier_contacts.email AS supplierEmail',
		)
		->leftJoin('po', 'po.supplier_id', '=', 'suppliers.id')
		->leftJoin('supplier_contacts', 'po.supplier_contact_id', '=', 'supplier_contacts.id')
		->leftJoin('lpb', 'po.id', '=', 'lpb.po_id')
		->whereIn('lpb.id', $id)
		->first();

	return $query;
}

function getVendor($id)
{
	$query = DB::table('suppliers')
		->select('suppliers.*')
		->where('id', $id)
		->first();

	return $query;
}

function isAdministrator()
{
	if (Auth::user()->type == 1) {
		return true;
	} else {
		return false;
	}
}

function isAdministratorCompany()
{
	if (Auth::user()->type == 2) {
		return true;
	} else {
		return false;
	}
}

function isAdministratorLocation()
{
	if (Auth::user()->type == 3) {
		return true;
	} else {
		return false;
	}
}

function isPurchasing()
{
	if (Auth::user()->type == 4) {
		return true;
	} else {
		return false;
	}
}

function isEmployee()
{
	if (Auth::user()->type == 5) {
		return true;
	} else {
		return false;
	}
}

function isEmployeeAdministrator()
{
	if (Auth::user()->type == 5 && Auth::user()->data_access == 1) {
		return true;
	} else {
		return false;
	}
}

function isLocationAdministrator()
{
	if (Auth::user()->type == 3 && Auth::user()->data_access == 1) {
		return true;
	} else {
		return false;
	}
}

function isAdmin()
{
	if (Auth::user()->type == 6) {
		return true;
	} else {
		return false;
	}
}

function getPaymentMethod($payment)
{
	if ($payment == 1) {
		return "CASH";
	} else if ($payment == 2) {
		return "TRANSFER";
	} else if ($payment == 3) {
		return "CHEQUE";
	} else if ($payment == 4) {
		return "GIRO";
	} else if ($payment == 5) {
		return "LC";
	} else {
		return "TT";
	}
}


function getCurrencySymbol($code)
{
	$code = trim($code);
	$query = DB::table('currencies')
		->select('symbol')
		->where('name', $code)
		->first();
	if ($query) return $query->symbol;
	else return "-";
}


function getStatusInventory($max, $min, $onhand, $raw = null)
{
	if ($max == $onhand) {
		if ($raw == null) {
			return "<span class='badge badge-info'>Max Stock</span>";
		} else {
			return "Max Stock";
		}
	} else if ($onhand >= $max) {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Over Stock</span>";
		} else {
			return "Over Stock";
		}
	} else if ($onhand <= $min) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Urgent Order</span>";
		} else {
			return "Urgent Order";
		}
	} else if ($onhand < $max && $onhand > $min) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Safe Stock</span>";
		} else {
			return "Safe Stock";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>-</span>";
		} else {
			return "-";
		}
	}
}

function statusInventory($status, $raw = null)
{
	if ($status == "Max Stock") {
		if ($raw == null) {
			return "<span class='badge badge-info'>Max Stock</span>";
		} else {
			return "Max Stock";
		}
	} else if ($status == "Over Stock") {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Over Stock</span>";
		} else {
			return "Over Stock";
		}
	} else if ($status == "Urgent Order") {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Urgent Order</span>";
		} else {
			return "Urgent Order";
		}
	} else if ($status == "Safe Stock") {
		if ($raw == null) {
			return "<span class='badge badge-success'>Safe Stock</span>";
		} else {
			return "Safe Stock";
		}
	} else {
		return "-";
	}
}


function cekDPM($id)
{

	$query = DB::table('purchase_items')
		->select('purchase_items.id')
		->where('purchase_items.purchase_id', $id)
		->where('purchase_items.status', 1)
		->get()
		->count();
	return $query;
}

function group_by($key, $data)
{
	$result = array();

	foreach ($data as $val) {
		if (array_key_exists($key, $val)) {
			$result[$val[$key]][] = $val;
		} else {
			$result[""][] = $val;
		}
	}

	return $result;
}

function getChecked($val, $arr)
{
	if ($val == $arr) {
		echo 'checked';
	}
}

function numberPrecision($number, $decimals = 0)
{
    $negation = ($number < 0) ? (-1) : 1;
    $coefficient = 10 ** $decimals;
    return $negation * floor((string)(abs($number) * $coefficient)) / $coefficient;
}

function format_number($val)
{
	return number_format($val, 2, ",", '.');
}

function getPOItemByDPM($id)
{

	$query = DB::table('po_items')
		->select('po_items.qty', 'po_items.price', 'po_items.discount', 'po.doc_no', 'po.publish', 'po.ppn', 'suppliers.name AS supplier', 'users.name AS purchaser')
		->leftJoin('po', 'po.id', '=', 'po_items.po_id')
		->leftJoin('suppliers', 'suppliers.id', '=', 'po.supplier_id')
		->leftJoin('users', 'po.created_by', '=', 'users.id')
		->where('po_items.pr_item_id', $id)
		->where('po.status', '!=', 0)
		->get();
	return $query;
}

function getLPBItemByDPM($id)
{

	$query = DB::table('lpb_items')
		->select('lpb_items.qty', 'lpb.doc_no', 'lpb.publish')
		->leftJoin('lpb', 'lpb.id', '=', 'lpb_items.lpb_id')
		->where('lpb_items.pr_item_id', $id)
		->get();
	return $query;
}

function getSPBItemByDPM($id)
{

	$sql = "SELECT t1.doc_no, t1.publish, t2.qty
	FROM spb t1
	INNER JOIN 
		(SELECT spb_id, COALESCE(SUM(spb_kolis.qty),0) AS qty
		FROM  spb_kolis
        WHERE spb_kolis.pr_item_id =  $id
		GROUP BY spb_id
		) t2
	ON t1.id = t2.spb_id
	";

	return DB::select($sql);
}


function getBPBItemByDPM($id)
{

	$sql = "SELECT
	t1.doc_no, t1.publish, t2.qty
	FROM bpb t1
	INNER JOIN 
		(SELECT bpb_id, COALESCE(SUM(bpb_items.qty),0) AS qty
		FROM bpb_items
        WHERE bpb_items.pr_item_id =  $id
		GROUP BY bpb_id
		) t2
	ON t1.id = t2.bpb_id
	";

	return DB::select($sql);
}


function getSPBKoliByLPB($spb_id,$lpb_id)
{

	$query = DB::table('spb_kolis')
		->select(
			'spb_kolis.id AS idKoli',
			'spb_kolis.annotation',
			'spb_kolis.qty AS qtyKoli',
			'suppliers.name AS supplier',
			'po.doc_no AS noPO',
			'purchase_requisitions.doc_no AS noPR',
			'lpb.doc_no AS noLPB',
			'lpb_items.qty AS qty',
			'po_items.price as price',
			'master_item_products.name AS product',
			'master_item_products.id AS productID',
			'departments.name AS department',
			'po_items.specification',
			'suppliers.id AS supplierID',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'master_item_brands.name AS productBrand',
			'po_items.measure'
		)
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
		->where('spb_kolis.spb_id', $spb_id)
		->where('spb_kolis.lpb_id', $lpb_id)
		->orderBy('spb_kolis.no', 'ASC')
		->get();
	return $query;
}


function getBPBKoliByLPB($id)
{

	$query = DB::table('bpb_items')
		->select(
			'bpb_items.*',
			'spb_kolis.id AS idKoli',
			'spb_kolis.qty AS qtyKoli',
			'spb_kolis.annotation',
			'po.doc_no AS noPO',
			'purchase_requisitions.doc_no AS noPR',
			'purchase_requisitions.dpm_no AS noDPM',
			'spb.doc_no AS noSPB',
			'lpb.doc_no AS noLPB',
			'master_item_products.id AS product_id',
			'master_item_products.name AS product',
			'po_items.specification',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'master_item_brands.name AS productBrand',
			'po_items.measure'
		)
		->leftJoin('spb_kolis', 'bpb_items.spb_item_id', '=', 'spb_kolis.id')
		->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
		->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
		->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
		->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
		->leftJoin('po', 'po_items.po_id', '=', 'po.id')
		->leftJoin('lpb', 'lpb_items.lpb_id', '=', 'lpb.id')
		->leftJoin('spb', 'spb_kolis.spb_id', '=', 'spb.id')
		->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
		->where('bpb_items.spb_item_id', $id)
		->orderBy('spb_kolis.no', 'ASC')
		->get();
	return $query;
}


function getBPBItemByID($id, $bpb_id)
{

	$query = DB::table('bpb_items')
		->select(
			'bpb_items.*',
			'spb_kolis.id AS idKoli',
			'spb_kolis.qty AS qtyKoli',
			'spb_kolis.annotation',
			'po.doc_no AS noPO',
			'purchase_requisitions.doc_no AS noPR',
			'purchase_requisitions.dpm_no AS noDPM',
			'lpb.doc_no AS noLPB',
			'master_item_products.id AS product_id',
			'master_item_products.name AS product',
			'po_items.specification',
			'master_item_products.code AS productCode',
			'master_item_products.part_number AS productPartNumber',
			'master_item_brands.name AS productBrand',
			'po_items.measure'
		)
		->leftJoin('spb_kolis', 'bpb_items.spb_item_id', '=', 'spb_kolis.id')
		->leftJoin('lpb_items', 'lpb_items.id', '=', 'spb_kolis.spb_item_id')
		->leftJoin('po_items', 'po_items.id', '=', 'lpb_items.po_item_id')
		->leftJoin('master_item_products', 'master_item_products.id', '=', 'lpb_items.product_id')
		->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
		->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
		->leftJoin('po', 'po_items.po_id', '=', 'po.id')
		->leftJoin('lpb', 'lpb_items.lpb_id', '=', 'lpb.id')
		->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'po.purchase_id')
		->where('bpb_items.spb_item_id', $id)
		->where('bpb_items.bpb_id', $bpb_id)
		->orderBy('spb_kolis.no', 'ASC')
		->get();

	return $query;
}

function currencyRupiahFormat($price)
{
	$rupiahFormat = number_format($price, 2, ',', '.');
	return $rupiahFormat;
}

function getStatusLibraryOnline($status, $raw = null)
{
	if ($status == 0) {
		if ($raw == null) {
			return "<span class='badge badge-info'>Waiting Approval</span>";
		} else {
			return "Waiting Approval";
		}
	} else if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-primary'>On Progress Approval</span>";
		} else {
			return "On Progress Approval";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Rejected</span>";
		} else {
			return "Rejected";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Accepted</span>";
		} else {
			return "Accepted";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Unknown</span>";
		} else {
			return "unknown";
		}
	}
}

function getStatusLeave($status, $raw = null)
{
	if ($status == 0) {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Draft</span>";
		} else {
			return "Draft";
		}
	} else if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-primary'>Publish (Waiting Approval)</span>";
		} else {
			return "Publish (Waiting Approval)";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-info'>On Progress Approval</span>";
		} else {
			return "On Progress Approval";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Rejected</span>";
		} else {
			return "Rejected";
		}
	} else if ($status == 4) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Accepted</span>";
		} else {
			return "Accepted";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Unknown</span>";
		} else {
			return "unknown";
		}
	}
}

function getStatusSPPD($status, $raw = null)
{
	if ($status == 0) {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Draft</span>";
		} else {
			return "Draft";
		}
	} else if ($status == 1) {
		if ($raw == null) {
			return "<span class='badge badge-primary'>Publish (Waiting Approval)</span>";
		} else {
			return "Publish (Waiting Approval)";
		}
	} else if ($status == 2) {
		if ($raw == null) {
			return "<span class='badge badge-info'>On Progress Approval</span>";
		} else {
			return "On Progress Approval";
		}
	} else if ($status == 3) {
		if ($raw == null) {
			return "<span class='badge badge-danger'>Rejected</span>";
		} else {
			return "Rejected";
		}
	} else if ($status == 4) {
		if ($raw == null) {
			return "<span class='badge badge-success'>Accepted</span>";
		} else {
			return "Accepted";
		}
	} else {
		if ($raw == null) {
			return "<span class='badge badge-warning'>Unknown</span>";
		} else {
			return "unknown";
		}
	}
}

function getStock($product_id, $location_id)
{
	$sqlStock = "SELECT a.stock_onhand as stock_onhand, a.stock_min as stock_min, a.stock_max as stock_max, a.updated_at as updated_at, a.location_id as location_id FROM inventories as a WHERE a.product_id = '$product_id'" . " and a.location_id = '" . $location_id . "' ORDER BY updated_at DESC LIMIT 1";
	return DB::select(DB::raw($sqlStock));
}

function getStockProductType($product_id, $location_id)
{
	$sqlStock = "SELECT 
	a.stock_onhand as stock_onhand,
 	a.stock_min as stock_min, 
	a.stock_max as stock_max, 
	a.updated_at as updated_at, 
	a.location_id as location_id 
	FROM inventories as a 
	WHERE a.product_id = '$product_id'" . " 
	and a.location_id = '" . $location_id . "' 
	ORDER BY updated_at DESC LIMIT 1";
	return DB::select(DB::raw($sqlStock));
}


function strleft($str, $separator)
{
	if (intval($separator)) {
		return substr($str, 0, $separator);
	} elseif ($separator === 0) {
		return $str;
	} else {
		$strpos = strpos($str, $separator);
		if ($strpos === false) {
			return $str;
		} else {
			return substr($str, 0, $strpos);
		}
	}
}

function strright($str, $separator)
{
	if (intval($separator)) {
		return substr($str, -$separator);
	} elseif ($separator === 0) {
		return $str;
	} else {
		$strpos = strpos($str, $separator);
		if ($strpos === false) {
			return $str;
		} else {
			return substr($str, -$strpos + 1);
		}
	}
}

function cleanFileName($string)
{
	return preg_replace('/[^A-Za-z0-9. -]/', '_', $string); // Remove all characters except A-Z, a-z, 0-9, dots, hyphens and spaces
}

function agingInventory($count)
{
	$result = "";
	if ($count >= 365) {
		$days = ($count % 365)  % 30;
		$months = floor(($count % 365) / 30);
		$years = floor($count / 365);
		$result = $years . " tahun " . $months . " bulan " . $days . " hari";
	} else if ($count > 0 && $count < 365) {
		$days = $count % 30;
		$months = ($count - $days) / 30;
		$result = $months . " bulan " . $days . " hari";
	} else if ($count == 0) {
		$result = "0 hari";
	}
	return $result;
}

function getCodeRankProductItem($product_id, $location_id)
{
	$inv  = DB::table('inventories')->where('product_id', $product_id)->where('location_id', $location_id)->first();
	return $inv;
}

function isWeekend($date)
{
	$check = (date('N', strtotime($date)) >= 6);
	if ($check) {
		return true;
	} else {
		return false;
	}
}


function getUserType($status)
{
	if ($status == 1) {
		return "<span class='badge badge-info'>Super Administrator</span>";
	} else if ($status == 2) {
		return "<span class='badge badge-success'>Company</span>";
	} else if ($status == 3) {
		return "<span class='badge badge-danger'>Warehouse</span>";
	} else if ($status == 4) {
		return "<span class='badge badge-warning'>Purchasing</span>";
	} else if ($status == 6) {
		return "<span class='badge badge-primary'>Administrator</span>";
	} else {
		return "<span class='badge badge-default'>Employee</span>";
	}
}


function has_dupes($array)
{
	$dupe_array = array();
	foreach ($array as $val) {
		if (++$dupe_array[$val] > 1) {
			return true;
		}
	}
	return false;
}



function getProductFrancoItem($id){

	$query = DB::table('bpb_items')
	  ->select('bpb_items.*',
	   'po_items.id AS idPO', 
	   'po_items.qty AS qtyPO',
	   'po_items.lpb_status',
	   'po_items.qty_parsial',
	   'po_items.price', 
	   'po_items.discount AS price_discount',
	   'po_items.measure',
	   'master_item_products.id AS product_id',
	   'po_items.specification',
	   'master_item_products.name AS product',
	   'master_item_products.code AS productCode',
	   'master_item_products.part_number AS productPartNumber', 
	   'master_item_products.measure_inventory AS productMeasure',  
	   'master_item_products.conversion AS productConversion', 
	   'master_item_brands.name AS productBrand',
	   'purchase_requisitions.doc_no AS noPR',
	   'purchase_requisitions.dpm_no AS noDPM',
	   'purchase_requisitions.location_id',
	  )
	  ->leftJoin('po_items', 'po_items.id', '=', 'bpb_items.spb_item_id')
	  ->leftJoin('purchase_items', 'purchase_items.id', '=', 'po_items.pr_item_id')
	  ->leftJoin('master_item_products', 'master_item_products.id', '=', 'purchase_items.product_id')
	  ->leftJoin('master_item_brands', 'master_item_brands.id', '=', 'master_item_products.brand_id')
	  ->leftJoin('purchase_requisitions', 'purchase_requisitions.id', '=', 'purchase_items.pr_id')
	  ->where('bpb_items.bpb_id', $id)
	  ->orderBy('idPO', 'ASC')
	  ->get();
	 return $query;
	

 }
