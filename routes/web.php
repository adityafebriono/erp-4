<?php

Route::get('logout', '\App\Http\Controllers\Auth\LoginController@logout');

/*
|------------------------------------------------------------------------------------
| Master
|------------------------------------------------------------------------------------
*/

Route::group(['prefix' => 'master', 'as' => 'master.', 'middleware'=>['auth']], function () {

    Route::get('generate/{param}', ['uses' => 'Master\MasterController@generate', 'as' => 'generate'] );

    Route::get('setting', ['uses' => 'Master\SettingController@index', 'as' => 'setting.index'] );
    Route::post('setting_spb_store', ['uses' => 'Master\SettingController@spbStore', 'as' => 'setting.spb.store'] );

    Route::resource('items', 'Master\ItemController')->except(['show']);
    Route::post('items_delete', ['uses' => 'Master\ItemController@delete', 'as' => 'items.delete']);
    Route::get('items_datatables', ['uses' => 'Master\ItemController@datatables', 'as' => 'items.datatables'] );
    Route::get('item_export', ['uses' => 'Master\ItemController@export', 'as' => 'items.export'] );

    Route::resource('item_products', 'Master\ItemProductController');
    Route::post('item_products_delete', ['uses' => 'Master\ItemProductController@delete', 'as' => 'item_products.delete']);
    Route::get('item_products_databales', ['uses' => 'Master\ItemProductController@datatables', 'as' => 'item_products.datatables'] );
    Route::get('item_products_search', ['uses' => 'Master\ItemProductController@search', 'as' => 'item_products.search'] );
    Route::get('item_products_upload', ['uses' => 'Master\ItemProductController@upload', 'as' => 'item_products.upload']);
    Route::post('item_products_import', ['uses' => 'Master\ItemProductController@import', 'as' => 'item_products.import']);
    Route::post('item_products_export', ['uses' => 'Master\ItemProductController@export', 'as' => 'item_products.export'] );

    Route::resource('measures', 'Master\MeasureController')->except(['show']);
    Route::post('measures_delete', ['uses' => 'Master\MeasureController@delete', 'as' => 'measures.delete']);
    Route::get('measures_datatables', ['uses' => 'Master\MeasureController@datatables', 'as' => 'measures.datatables'] );
    Route::get('measures_export', ['uses' => 'Master\MeasureController@export', 'as' => 'measures.export'] );
    Route::get('measures_upload', ['uses' => 'Master\MeasureController@upload', 'as' => 'measures.upload']);
    Route::post('measures_import', ['uses' => 'Master\MeasureController@import', 'as' => 'measures.import']);

    Route::resource('brands', 'Master\BrandController')->except(['show']);
    Route::post('brands_delete', ['uses' => 'Master\BrandController@delete', 'as' => 'brands.delete']);
    Route::get('brands_datatables', ['uses' => 'Master\BrandController@datatables', 'as' => 'brands.datatables'] );
    Route::get('brands_export', ['uses' => 'Master\BrandController@export', 'as' => 'brands.export'] );
    Route::get('brands_upload', ['uses' => 'Master\BrandController@upload', 'as' => 'brands.upload']);
    Route::post('brands_import', ['uses' => 'Master\BrandController@import', 'as' => 'brands.import']);

    Route::resource('project', 'Master\ProjectController')->except(['show']);
    Route::get('project_datatables', ['uses' => 'Master\ProjectController@datatables', 'as' => 'project.datatables'] );
    Route::get('project_export', ['uses' => 'Master\ProjectController@export', 'as' => 'project.export'] );

    Route::resource('expeditions', 'Master\ExpeditionController')->except(['show']);
    Route::post('expeditions_delete', ['uses' => 'Master\ExpeditionController@delete', 'as' => 'expeditions.delete']);
    Route::get('expeditions_datatables', ['uses' => 'Master\ExpeditionController@datatables', 'as' => 'expeditions.datatables'] );
 
    Route::get('get_item', ['uses' => 'Master\ItemController@getItem'] );
    Route::get('get_product/{pid?}', ['uses' => 'Master\ItemProductController@loadData','as' => 'get_product' ] );
    Route::get('get_products/{pid?}', ['uses' => 'Master\ItemProductController@getData','as' => 'get_products' ] );
    Route::get('get_product_name/', ['uses' => 'Master\ItemProductController@getProductByName'] );
    Route::get('get_type/{id}', ['uses' => 'Master\ItemProductController@getType'] );
    Route::get('get_item_detail/{id?}', ['uses' => 'Master\ItemController@getItemDetail', 'as' => 'get_item_detail'] );
    Route::get('get_measure', ['uses' => 'Master\MasterController@getMeasure'] );

    Route::get('get_city', ['uses' => 'Master\MasterController@getCity'] );
    Route::get('get_province', ['uses' => 'Master\MasterController@getProvince'] );
    Route::get('get_regency/{pid}', ['uses' => 'Master\MasterController@getRegency'] );
    Route::get('get_district/{pid}', ['uses' => 'Master\MasterController@getDistrict'] );
    Route::get('get_districts/{pid}', ['uses' => 'Master\MasterController@getDistricts'] );
    Route::get('get_village/{pid}', ['uses' => 'Master\MasterController@getVillage'] );
    Route::get('get_villages/{pid}', ['uses' => 'Master\MasterController@getVillages'] );
    Route::get('get_employee/{id?}/', ['uses' => 'Hr\EmployeeController@loadData','as' => 'get_employee'] );
    Route::get('get_user/{id?}', ['uses'  => 'Master\MasterController@loadDataUsers','as' => 'get_user'] );
    Route::get('get_operator/{id?}', ['uses'  => 'Master\MasterController@loadDataOperator','as' => 'get_operator'] );
    Route::get('get_expedition/{id?}', ['uses'  => 'Master\MasterController@loadDataExpedition','as' => 'get_expedition'] );
    Route::get('get_user_purchasing', ['uses'  => 'Master\MasterController@loadUsersPurchasing','as' => 'get_user_purchasing'] );
    Route::get('search_user/{id}', ['uses'  => 'Master\MasterController@searchUsers'] );
    Route::get('search_department/{id}', ['uses'  => 'Master\MasterController@searchDepartments'] );

    //Get Organisasi
    Route::get('get_department/{id?}', ['uses' => 'Master\DepartmentController@getItem','as' => 'get_department'] );
    Route::get('get_department_coa_id/{id}', ['uses' => 'Master\CostCentreController@getByIdDepartment'] );
    Route::get('get_location/{id?}', ['uses' => 'Master\WorkareaController@getItem','as' => 'get_location'] );

    Route::resource('request_item_products', 'Master\RequestItemProductController');
    Route::post('request_item_products_delete', ['uses' => 'Master\RequestItemProductController@delete', 'as' => 'request_item_products.delete']);
    Route::get('request_item_products_databales', ['uses' => 'Master\RequestItemProductController@datatables', 'as' => 'request_item_products.datatables'] );
    Route::post('request_item_products_mass_destroy', ['uses' => 'Master\RequestItemProductController@massDestroy', 'as' => 'request_item_products.mass_destroy']);
    Route::post('request_item_products_approve', ['uses' => 'Master\RequestItemProductController@approve', 'as' => 'request_item_products.approve']);

});

/*
|------------------------------------------------------------------------------------
| Organisasi
|------------------------------------------------------------------------------------
*/

Route::group(['prefix' => ADMIN, 'as' => ADMIN . '.', 'middleware'=>['auth']], function () {
    Route::get('dashboard', ['uses' => 'DashboardController@index', 'as' => 'dashboard'] );
    Route::resource('permissions', 'Admin\PermissionsController');
    Route::get('permission_datatables', ['uses' => 'Admin\PermissionsController@datatables', 'as' => 'permissions.datatables'] );
    Route::post('permission_delete', ['uses' => 'Admin\PermissionsController@delete', 'as' => 'permissions.delete']);

    Route::resource('roles', 'Admin\RolesController');
    Route::post('roles_mass_destroy', ['uses' => 'Admin\RolesController@massDestroy', 'as' => 'roles.mass_destroy']);
    Route::resource('users', 'Admin\UsersController');
    Route::post('users_delete', ['uses' => 'Admin\UsersController@delete', 'as' => 'users.delete']);
    Route::get('users_datatables', ['uses' => 'Admin\UsersController@datatables', 'as' => 'users.datatables'] );
    Route::get('users_password/{id}', ['uses' => 'Admin\UsersController@password', 'as' => 'users.password'] );
    Route::post('users_password_store/{id}', ['uses' => 'Admin\UsersController@update_password', 'as' => 'users.password.store'] );

});

Route::group(['middleware' => ['auth']],  function () {

    Route::get('get_dpm_js/{id?}', ['uses' => 'Logistic\PurchaseRequestController@getJs', 'as' => 'dpm.js'] );
    Route::get('get_spb_js/{id?}/{val?}/{i?}', ['uses' => 'Logistic\SpbController@getJs', 'as' => 'spb.js'] );
    Route::get('get_ttb_js/{id?}', ['uses' => 'Logistic\TtbController@getJs', 'as' => 'ttb.js'] );

    //Profile
    Route::get('profile', ['uses'  => 'Admin\ProfileController@index', 'as' => 'profile'] );
    Route::match(['get', 'post'], 'profile/change_profile', ['uses' => 'Admin\ProfileController@changeProfile', 'as' => 'profile.change_profile']);
    Route::match(['get', 'post'], 'profile/change_password', ['uses' => 'Admin\ProfileController@changePassword', 'as' => 'profile.change_password']);

    //Logistic
    Route::resource('purchase_request', 'Logistic\PurchaseRequestController');
    Route::get('purchase_item', ['uses' => 'Logistic\PurchaseRequestController@create_item', 'as' => 'purchase_request.item'] );
    Route::get('purchase_request_datatables', ['uses' => 'Logistic\PurchaseRequestController@datatables', 'as' => 'purchase_request.datatables'] );
    Route::post('purchase_request_delete', ['uses' => 'Logistic\PurchaseRequestController@delete', 'as' => 'purchase_request.delete']);
    Route::get('purchase_request_search', ['uses' => 'Logistic\PurchaseRequestController@search', 'as' => 'purchase_request.search'] );
    Route::get('purchase_print/{id}/{type}', ['uses' => 'Logistic\PurchaseRequestController@print', 'as' => 'purchase_request.print'] );
    Route::get('purchase_notes/{id}', ['uses' => 'Logistic\PurchaseRequestController@getPrItemNotes', 'as' => 'purchase_request_item.notes'] );
    Route::get('purchase_export/', ['uses' => 'Logistic\PurchaseRequestController@export', 'as' => 'purchase_request.export'] );
    Route::get('purchase_export_historical/', ['uses' => 'Logistic\PurchaseRequestController@export_historical', 'as' => 'purchase_request.export_historical'] );
    Route::post('purchase_publish/{id}', ['uses' => 'Logistic\PurchaseRequestController@publish', 'as' => 'purchase_request.publish'] );
    Route::get('purchase_remove_item', ['uses' => 'Logistic\PurchaseRequestController@remove_item', 'as' => 'purchase_request.remove_item'] );

    Route::get('purchase_order/{id}', ['uses' => 'Logistic\PurchaseOrderController@show', 'as' => 'purchase_order.show'] );

    Route::get('purchase_revision', ['uses' => 'Logistic\PurchaseRequestRevisionController@index', 'as' => 'purchase_revision.index'] );
    Route::get('purchase_revision_datatables', ['uses' => 'Logistic\PurchaseRequestRevisionController@datatables', 'as' => 'purchase_revision.datatables'] );
    Route::get('purchase_revision_edit/{id}', ['uses' => 'Logistic\PurchaseRequestRevisionController@edit', 'as' => 'purchase_revision.edit'] );
    Route::post('purchase_revision_publish', ['uses' => 'Logistic\PurchaseRequestRevisionController@publish', 'as' => 'purchase_revision.publish'] );

    //Master Company
    Route::resource('company', 'Master\CompanyController');
    Route::resource('workarea', 'Master\WorkareaController', ['parameters' => [
        'index' => 'id',
        'create' => 'id',
        'edit' => 'id',
        'destroy' => 'id'
    ]]);
    Route::get('workarea/datatables/{company_id}', ['uses' => 'Master\WorkareaController@datatables', 'as' => 'workarea.datatables'] );
    Route::get('workarea_approval/{id}', ['uses' => 'Master\WorkareaController@approval', 'as' => 'workarea.approval']);
    Route::post('workarea_approval_store', ['uses' => 'Master\WorkareaController@approval_store', 'as' => 'workarea.approval.store']);

    Route::resource('department', 'Master\DepartmentController', ['parameters' => [
        'index' => 'id',
        'create' => 'id',
        'edit' => 'id',
        'destroy' => 'id'
    ]]);
    Route::get('department/datatables/{company_id}', ['uses' => 'Master\DepartmentController@datatables', 'as' => 'department.datatables'] );
    Route::match(['get', 'post'], 'department_import', ['uses' => 'Master\DepartmentController@import', 'as' => 'department.import']);
    Route::get('department_export', ['uses' => 'Master\DepartmentController@export', 'as' => 'department.export'] );

    Route::resource('cost_centre', 'Master\CostCentreController', ['parameters' => [
        'index' => 'id',
        'create' => 'id',
        'edit' => 'id',
        'destroy' => 'id'
    ]]);
    Route::get('cost_centre/datatables/{company_id}', ['uses' => 'Master\CostCentreController@datatables', 'as' => 'cost_centre.datatables'] );
    Route::get('cost_centre_export', ['uses' => 'Master\CostCentreController@export', 'as' => 'cost_centre.export'] );
    Route::get('cost_centre_upload', ['uses' => 'Master\CostCentreController@upload', 'as' => 'cost_centre.upload']);
    Route::post('cost_centre_import', ['uses' => 'Master\CostCentreController@import', 'as' => 'cost_centre.import']);

    Route::get('announcement_read', ['uses' => 'Hr\AnnouncementController@read', 'as' => 'announcement.read'] );
    Route::post('announcement_read', ['uses' => 'Hr\AnnouncementController@search', 'as' => 'announcement.search'] );

    Route::get('notifications', ['uses' => 'Admin\NotificationController@index', 'as' => 'notifications'] );
    Route::get('notifications/{id}', ['uses' => 'Admin\NotificationController@show', 'as' => 'notifications.show'] );
    Route::get('notifications_clear', ['uses' => 'Admin\NotificationController@clear', 'as' => 'notifications.clear'] );
  
});


/*
|------------------------------------------------------------------------------------
| Purchasing
|------------------------------------------------------------------------------------
*/

Route::group(['prefix' => 'purchasing', 'as' => 'purchasing.', 'middleware'=>['auth']], function () {

    Route::resource('po', 'Purchasing\PoController');
    Route::post('po_delete', ['uses' => 'Purchasing\PoController@delete', 'as' => 'po.delete']);
    Route::get('po_datatables', ['uses' => 'Purchasing\PoController@datatables', 'as' => 'po.datatables'] );
    Route::get('po_search', ['uses' => 'Purchasing\PoController@search', 'as' => 'po.search'] );
    Route::get('po_print/{id}/{type}', ['uses' => 'Purchasing\PoController@print', 'as' => 'po.print'] );
    Route::post('po_print_merge', ['uses' => 'Purchasing\PoController@print_merge', 'as' => 'po.print.merge'] );
    Route::post('po_export', ['uses' => 'Purchasing\PoController@export', 'as' => 'po.export'] );
    Route::post('po_publish/{id}', ['uses' => 'Purchasing\PoController@publish', 'as' => 'po.publish'] );
    Route::post('po_revision', ['uses' => 'Purchasing\PoController@revision', 'as' => 'po.revision'] );
    Route::post('po_cancel', ['uses' => 'Purchasing\PoController@cancel', 'as' => 'po.cancel'] );
    Route::get('po_remove_item', ['uses' => 'Purchasing\PoController@remove', 'as' => 'po.remove_item'] );
    Route::get('get_po', ['uses' => 'Purchasing\PoController@loadData'] );
    Route::get('get_po_lpb/', ['uses' => 'Purchasing\PoController@getPOlpb'] );

    Route::get('dph/{id}', ['uses' => 'Purchasing\PrController@dph', 'as' => 'dph'] );
    Route::post('dph_store', ['uses' => 'Purchasing\PrController@dph_store', 'as' => 'dph.store'] );

    Route::get('pr', ['uses' => 'Purchasing\PrController@index', 'as' => 'pr'] );
    Route::get('pr_show/{id}', ['uses' => 'Purchasing\PrController@show', 'as' => 'pr.show'] );
    Route::get('pr_history/{id}', ['uses' => 'Purchasing\PrController@history', 'as' => 'pr.history'] );
    Route::get('pr_datatables', ['uses' => 'Purchasing\PrController@datatables', 'as' => 'pr.datatables'] );
    Route::get('pr_category/{id}', ['uses' => 'Purchasing\PrController@category', 'as' => 'pr.category'] );
    Route::get('pr_datatables_category/{id}', ['uses' => 'Purchasing\PrController@datatablesCategory', 'as' => 'pr.datatables.category'] );
    Route::get('pr_search', ['uses' => 'Purchasing\PrController@search', 'as' => 'pr.search'] );
    Route::get('pr_print/{id}/{type}', ['uses' => 'Purchasing\PrController@print', 'as' => 'pr.print'] );
    Route::post('pr_print_merge', ['uses' => 'Purchasing\PrController@print_merge', 'as' => 'pr.print.merge'] );
    Route::get('pr_export', ['uses' => 'Purchasing\PrController@export', 'as' => 'pr.export'] );
    Route::post('pr_revision', ['uses' => 'Purchasing\PrController@revision', 'as' => 'pr.revision'] );
    Route::post('pr_close', ['uses' => 'Purchasing\PrController@close', 'as' => 'pr.close'] );
    Route::match(['get', 'post'],'pr_assign', ['uses' => 'Purchasing\PrController@assign', 'as' => 'pr.assign'] );
    Route::match(['get', 'post'],'pr_reassign', ['uses' => 'Purchasing\PrController@reassign', 'as' => 'pr.reassign'] );
    Route::post('pr_done', ['uses' => 'Purchasing\PrController@done', 'as' => 'pr.done'] );

    Route::resource('suppliers', 'Purchasing\SupplierController');
    Route::post('suppliers_delete', ['uses' => 'Purchasing\SupplierController@delete', 'as' => 'suppliers.delete']);
    Route::post('suppliers_blacklist', ['uses' => 'Purchasing\SupplierController@blacklist', 'as' => 'suppliers.blacklist']);
    Route::get('suppliers_datatables', ['uses' => 'Purchasing\SupplierController@datatables', 'as' => 'suppliers.datatables'] );
    Route::get('suppliers_remove_pic', ['uses' => 'Purchasing\SupplierController@remove_pic', 'as' => 'suppliers.remove_pic'] );
    Route::get('suppliers_pic/{id}', ['uses' => 'Purchasing\SupplierController@pic', 'as' => 'suppliers.pic']);
    Route::get('suppliers_export', ['uses' => 'Purchasing\SupplierController@export', 'as' => 'suppliers.export']);
    Route::post('suppliers_pic', ['uses' => 'Purchasing\SupplierController@picStore', 'as' => 'suppliers.picStore']);
    Route::match(['get', 'post'], 'suppliers_import', ['uses' => 'Purchasing\SupplierController@import', 'as' => 'suppliers.import']);

    Route::resource('payment_terms', 'Purchasing\PaymentTermController')->except(['show']);
    Route::post('payment_terms_delete', ['uses' => 'Purchasing\PaymentTermController@delete', 'as' => 'payment_terms.delete']);
    Route::get('payment_terms_datatables', ['uses' => 'Purchasing\PaymentTermController@datatables', 'as' => 'payment_terms.datatables'] );

    Route::get('approval', ['uses' => 'Purchasing\ApprovalController@index', 'as' => 'approval']);
    Route::get('approval/config/{id}', ['uses' => 'Purchasing\ApprovalController@config', 'as' => 'approval.config']);
    Route::get('approval_datatables', ['uses' => 'Purchasing\ApprovalController@datatables', 'as' => 'approval.datatables'] );
    Route::post('approval_store', ['uses' => 'Purchasing\\ApprovalController@store', 'as' => 'approval.store']);

    Route::resource('po_terms', 'Purchasing\PoTermController')->except(['show']);
    Route::post('po_terms_delete', ['uses' => 'Purchasing\PoTermController@delete', 'as' => 'po_terms.delete']);
    Route::get('po_terms_datatables', ['uses' => 'Purchasing\PoTermController@datatables', 'as' => 'po_terms.datatables'] );

    Route::resource('currency', 'Purchasing\CurrencyController')->except(['show']);
    Route::get('currency_datatables', ['uses' => 'Purchasing\CurrencyController@datatables', 'as' => 'currency.datatables'] );

    Route::resource('price_terms', 'Purchasing\PriceTermController')->except(['show']);
    Route::post('price_terms_delete', ['uses' => 'Purchasing\PriceTermController@delete', 'as' => 'price_terms.delete']);
    Route::get('price_terms_datatables', ['uses' => 'Purchasing\PriceTermController@datatables', 'as' => 'price_terms.datatables'] );

    Route::resource('po_notes', 'Purchasing\PoNotesController')->except(['show']);
    Route::post('po_notes_delete', ['uses' => 'Purchasing\PoNotesController@delete', 'as' => 'po_notes.delete']);
    Route::get('po_notes_datatables', ['uses' => 'Purchasing\PoNotesController@datatables', 'as' => 'po_notes.datatables'] );

    Route::resource('payment_methods', 'Purchasing\PaymentMethodController')->except(['show']);
    Route::post('payment_methods_delete', ['uses' => 'Purchasing\PaymentMethodController@delete', 'as' => 'payment_methods.delete']);
    Route::get('payment_methods_datatables', ['uses' => 'Purchasing\PaymentMethodController@datatables', 'as' => 'payment_methods.datatables'] );

    Route::get('get_notes/{id?}', ['uses' => 'Purchasing\PoNotesController@getNotesDetail', 'as' => 'get_notes'] );
    Route::get('get_supplier', ['uses' => 'Purchasing\SupplierController@loadData', 'as' => 'get_supplier'] );
    Route::get('get_payment_term', ['uses' => 'Purchasing\SupplierController@getPaymentTerm','as' => 'get_payment_term'] );
    Route::get('get_supplier_pic/{pid?}', ['uses' => 'Purchasing\SupplierController@getSupplierContact','as' => 'get_supplier_pic'] );
    Route::get('get_supplier_pic_detail/{id?}', ['uses' => 'Purchasing\SupplierController@getSupplierContactDetail','as' => 'get_supplier_pic_detail'] );
    Route::get('get_pr/{location}', ['uses' => 'Logistic\PurchaseRequestController@getPR'] );

    Route::get('purchase_order_history/{id}', ['uses' =>'Purchasing\PoController@getItems', 'as' => 'po.items'] );

    Route::resource('itemslatestprice', 'Purchasing\ItemlatestpriceController');
    Route::get('itemslatestprice_datatables', ['uses' => 'Purchasing\ItemlatestpriceController@datatables', 'as' => 'itemslatestprice.datatables'] );

    Route::get('monitoring_pr', ['uses' => 'Purchasing\MonitoringItemController@index', 'as' => 'monitoring_pr'] );
    Route::get('monitoring_pr_datatables', ['uses' => 'Purchasing\MonitoringItemController@datatables', 'as' => 'monitoring_pr.datatables'] );
    Route::get('monitoring_pr_search', ['uses' => 'Purchasing\MonitoringItemController@search', 'as' => 'monitoring_pr.search'] );
    Route::get('monitoring_pr_export', ['uses' => 'Purchasing\MonitoringItemController@export', 'as' => 'monitoring_pr.export'] );
    Route::get('monitoring_pr_detail/{id}', ['uses' => 'Purchasing\MonitoringItemController@detail', 'as' => 'monitoring_pr.detail'] );

});

/*
|------------------------------------------------------------------------------------
| Approval
|------------------------------------------------------------------------------------
*/

Route::group(['prefix' => 'approval', 'as' => 'approval.', 'middleware'=>['auth']], function () {

    Route::get('purchase', ['uses' => 'Approval\PurchaseController@index', 'as' => 'purchase.index'] );
    Route::post('purchase_hold', ['uses' => 'Approval\PurchaseController@hold', 'as' => 'purchase.hold'] );
    Route::get('purchase_set/{id}', ['uses' => 'Approval\PurchaseController@set', 'as' => 'purchase.set'] );
    Route::post('purchase_update/{id}', ['uses' => 'Approval\PurchaseController@update', 'as' => 'purchase.update'] );
    Route::get('purchase_datatables', ['uses' => 'Approval\PurchaseController@datatables', 'as' => 'purchase.datatables'] );

    Route::get('po', ['uses' => 'Approval\PoController@index', 'as' => 'po.index'] );
    Route::get('po_set/{id}', ['uses' => 'Approval\PoController@set', 'as' => 'po.set'] );
    Route::post('po_update/{id}', ['uses' => 'Approval\PoController@update', 'as' => 'po.update'] );
    Route::post('po_update_multiple', ['uses' => 'Approval\PoController@updateMultiple', 'as' => 'po.update.multiple'] );
    Route::get('po_datatables', ['uses' => 'Approval\PoController@datatables', 'as' => 'po.datatables'] );

});


/*
|------------------------------------------------------------------------------------
| Monitoring
|------------------------------------------------------------------------------------
*/

Route::group(['prefix' => 'logistic', 'as' => 'logistic.', 'middleware'=>['auth']], function () {

    Route::get('monitoring', ['uses' => 'Logistic\MonitoringController@index', 'as' => 'monitoring.dpm'] );
    Route::get('monitoring_datatables', ['uses' => 'Logistic\MonitoringController@datatables', 'as' => 'monitoring.dpm.datatables'] );
    Route::get('monitoring_detail/{id}', ['uses' => 'Logistic\MonitoringController@detail', 'as' => 'monitoring.dpm.detail'] );
    Route::get('monitoring_search', ['uses' => 'Logistic\MonitoringController@search', 'as' => 'monitoring.dpm.search'] );
    Route::post('monitoring_export/', ['uses' => 'Logistic\MonitoringController@export', 'as' => 'monitoring.dpm.export'] );

    Route::get('monitoring_inv', ['uses' => 'Logistic\MonitoringInvController@index', 'as' => 'monitoring.inv'] );
    Route::get('monitoring_inv_datatables', ['uses' => 'Logistic\MonitoringInvController@datatables', 'as' => 'monitoring.inv.datatables'] );
    Route::get('monitoring_inv_detail/{id}', ['uses' => 'Logistic\MonitoringInvController@detail', 'as' => 'monitoring.inv.detail'] );
    Route::get('monitoring_inv_search', ['uses' => 'Logistic\MonitoringInvController@search', 'as' => 'monitoring.inv.search'] );
    Route::post('monitoring_inv_export/', ['uses' => 'Logistic\MonitoringInvController@export', 'as' => 'monitoring.inv.export'] );

    Route::get('monitoring_item', ['uses' => 'Logistic\MonitoringItemController@index', 'as' => 'monitoring.item'] );
    Route::get('monitoring_item_datatables', ['uses' => 'Logistic\MonitoringItemController@datatables', 'as' => 'monitoring.item.datatables'] );
    Route::get('monitoring_item_detail/{id}', ['uses' => 'Logistic\MonitoringItemController@detail', 'as' => 'monitoring.item.detail'] );
    Route::get('monitoring_item_search', ['uses' => 'Logistic\MonitoringItemController@search', 'as' => 'monitoring.item.search'] );


/*
|------------------------------------------------------------------------------------
| Monitoring Inventory
|------------------------------------------------------------------------------------
*/

    Route::resource('lpb', 'Logistic\LpbController', ['parameters' => ['create' => 'id']]);
    Route::get('lpb_po', ['uses' => 'Logistic\LpbController@list', 'as' => 'lpb.list'] );
    Route::get('lpb_po_datatabels', ['uses' => 'Logistic\LpbController@listDatatables', 'as' => 'lpb.list.datatables'] );
    Route::get('lpb_datatables', ['uses' => 'Logistic\LpbController@datatables', 'as' => 'lpb.datatables'] );
    Route::get('lpb_search', ['uses' => 'Logistic\LpbController@search', 'as' => 'lpb.search'] );
    Route::post('lpb_delete', ['uses' => 'Logistic\LpbController@delete', 'as' => 'lpb.delete']);
    Route::get('lpb_print/{id}/{type}', ['uses' => 'Logistic\LpbController@print', 'as' => 'lpb.print'] );
    Route::get('lpb_detail/{id}', ['uses' => 'Logistic\LpbController@detail', 'as' => 'lpb.detail'] );
    Route::get('lpb_export/', ['uses' => 'Logistic\LpbController@export', 'as' => 'lpb.export'] );

    Route::resource('spb', 'Logistic\SpbController', ['parameters' => ['create' => 'id']]);
    Route::get('spb_datatables', ['uses' => 'Logistic\SpbController@datatables', 'as' => 'spb.datatables'] );
    Route::get('spb_lpb', ['uses' => 'Logistic\SpbController@list', 'as' => 'spb.list'] );
    Route::get('spb_lpb_datatabels', ['uses' => 'Logistic\SpbController@listDatatables', 'as' => 'spb.list.datatables'] );
    Route::get('spb_search', ['uses' => 'Logistic\SpbController@search', 'as' => 'spb.search'] );
    Route::post('spb_delete', ['uses' => 'Logistic\SpbController@delete', 'as' => 'spb.delete']);
    Route::get('spb_print/{id}/{type}', ['uses' => 'Logistic\SpbController@print', 'as' => 'spb.print'] );
    Route::post('spb_revision', ['uses' => 'Logistic\SpbController@revision', 'as' => 'spb.revision'] );
    Route::get('spb_export/', ['uses' => 'Logistic\SpbController@export', 'as' => 'spb.export'] );
    Route::post('spb_publish/{id}', ['uses' => 'Logistic\SpbController@publish', 'as' => 'spb.publish'] );
    Route::get('spb_popup/{id}', ['uses' => 'Logistic\SpbController@popup', 'as' => 'spb.popup'] );
    Route::get('spb_items', ['uses' => 'Logistic\SpbController@remove', 'as' => 'spb.item'] );
    Route::get('spb_remove_lpb', ['uses' => 'Logistic\SpbController@remove_lpb', 'as' => 'spb.remove_lpb'] );


    Route::resource('bpb', 'Logistic\BpbController', ['parameters' => ['create' => 'id']]);
    Route::get('bpb_datatables', ['uses' => 'Logistic\BpbController@datatables', 'as' => 'bpb.datatables'] );
    Route::get('bpb_spb', ['uses' => 'Logistic\BpbController@list', 'as' => 'bpb.list'] );
    Route::get('bpb_spb_datatables', ['uses' => 'Logistic\BpbController@listDatatables', 'as' => 'bpb.list.datatables'] );
    Route::get('bpb_search', ['uses' => 'Logistic\BpbController@search', 'as' => 'bpb.search'] );
    Route::post('bpb_delete', ['uses' => 'Logistic\BpbController@delete', 'as' => 'bpb.delete']);
    Route::get('bpb_print/{id}/{type}', ['uses' => 'Logistic\BpbController@print', 'as' => 'bpb.print'] );
    Route::get('bpb_export/', ['uses' => 'Logistic\BpbController@export', 'as' => 'bpb.export'] );
    Route::post('bpb_publish/{id}', ['uses' => 'Logistic\BpbController@publish', 'as' => 'bpb.publish'] );

    Route::resource('bpb_franco', 'Logistic\BpbFrancoController', ['parameters' => ['create' => 'id']]);
    Route::get('bpb_franco_datatables', ['uses' => 'Logistic\BpbFrancoController@datatables', 'as' => 'bpb_franco.datatables'] );
    Route::get('bpb_franco_spb', ['uses' => 'Logistic\BpbFrancoController@list', 'as' => 'bpb_franco.list'] );
    Route::get('bpb_franco_spb_datatables', ['uses' => 'Logistic\BpbFrancoController@listDatatables', 'as' => 'bpb_franco.list.datatables'] );
    Route::get('bpb_franco_search', ['uses' => 'Logistic\BpbFrancoController@search', 'as' => 'bpb_franco.search'] );
    Route::post('bpb_franco_delete', ['uses' => 'Logistic\BpbFrancoController@delete', 'as' => 'bpb_franco.delete']);
    Route::get('bpb_franco_print/{id}/{type}', ['uses' => 'Logistic\BpbFrancoController@print', 'as' => 'bpb_franco.print'] );
    Route::get('bpb_franco_export/', ['uses' => 'Logistic\BpbFrancoController@export', 'as' => 'bpb_franco.export'] );
    Route::post('bpb_franco_publish/{id}', ['uses' => 'Logistic\BpbFrancoController@publish', 'as' => 'bpb.publish'] );

    Route::resource('inventory', 'Logistic\InventoryController');
    Route::get('inventory_datatables', ['uses' => 'Logistic\InventoryController@datatables', 'as' => 'inventory.datatables'] );
    Route::get('inventory_search', ['uses' => 'Logistic\InventoryController@search', 'as' => 'inventory.search'] );
    Route::get('inventory_datatables_search', ['uses' => 'Logistic\InventoryController@search_datatables', 'as' => 'inventory.datatables.search'] );
    Route::post('inventory_delete', ['uses' => 'Logistic\InventoryController@delete', 'as' => 'inventory.delete']);
    Route::get('inventory_qr/{id}', ['uses' => 'Logistic\InventoryController@qr', 'as' => 'inventory.qr'] );
    Route::post('inventory_export/', ['uses' => 'Logistic\InventoryController@export', 'as' => 'inventory.export'] );
    Route::post('inventory_export_aging/', ['uses' => 'Logistic\InventoryController@export_aging', 'as' => 'inventory.export_aging'] );
    Route::post('inventory_stock_opname/', ['uses' => 'Logistic\InventoryController@stock_opname', 'as' => 'inventory.stock_opname'] );
    Route::post('inventory_proses/', ['uses' => 'Logistic\InventoryController@proses', 'as' => 'inventory.proses'] );
    Route::get('inventory_print_qr', ['uses' => 'Logistic\InventoryController@print_qr', 'as' => 'inventory.print_qr'] );
    Route::match(['get', 'post'], 'inventory_import', ['uses' => 'Logistic\InventoryController@import', 'as' => 'inventory.import']);

    Route::get('inventory_mutation', ['uses' => 'Logistic\InventoryMutationController@index', 'as' => 'inventory.mutation'] );
    Route::get('inventory_mutation_export', ['uses' => 'Logistic\InventoryMutationController@export', 'as' => 'inventory.mutation.export'] );

    Route::get('inventory_mutation_summary_month', ['uses' => 'Logistic\InventoryMutationController@summary_month', 'as' => 'inventory.mutation.summary_month'] );
    Route::get('inventory_mutation_summary_month_datatables/{month}/{year}', ['uses' => 'Logistic\InventoryMutationController@datatables_month', 'as' => 'inventory.mutation.summary_month.datatables'] );
    Route::post('inventory_mutation_summary_month_export', ['uses' => 'Logistic\InventoryMutationController@summary_month_export', 'as' => 'inventory.mutation.summary_month.export'] );

    Route::get('get_stock/{product_id?}/{product_type?}/{location_id?}', ['uses' => 'Logistic\InventoryController@getQty', 'as' => 'get_stock'] );
    Route::get('get_stock_product/{product_id?}/{location_id?}', ['uses' => 'Logistic\InventoryController@getStock', 'as' => 'get_stock_product'] );
    Route::get('get_inventory/{location_id?}', ['uses' => 'Logistic\InventoryController@loadData', 'as' => 'inventory.get_data'] );
    Route::get('get_data_inventory/{location_id?}', ['uses' => 'Logistic\InventoryController@getData', 'as' => 'inventory.getdata'] );

    Route::get('history/{id}', ['uses' => 'Logistic\InventoryController@history','as' => 'inventory.history']);
    Route::get('history_export/{id}', ['uses' => 'Logistic\InventoryController@history_export','as' => 'inventory.history.export']);
    Route::get('history_datatables/{id}', ['uses' => 'Logistic\InventoryController@historyDatatables', 'as' => 'inventory.history.datatables'] );

    Route::get('adjustment/{id}', ['uses' => 'Logistic\InventoryController@adjustment','as' => 'inventory.adjustment']);
    Route::get('adjustment_datatables/{id}', ['uses' => 'Logistic\InventoryController@adjustmentDatatables', 'as' => 'inventory.adjustment.datatables'] );
    Route::get('adjustment_add/{id}', ['uses' => 'Logistic\InventoryController@getAdjustment','as' => 'inventory.adjustment.add']);
    Route::post('adjustment_store', ['uses' => 'Logistic\InventoryController@storeAdjustment','as' => 'inventory.adjustment.store']);
    Route::get('adjustment_print/{id}', ['uses' => 'Logistic\InventoryController@getPrintAdjustment', 'as' => 'inventory.adjustment.print'] );

    Route::resource('adjustment_stock', 'Logistic\AdjustmentStockController');
    Route::get('adjustment_stock_datatables', ['uses' => 'Logistic\AdjustmentStockController@datatables', 'as' => 'adjustment_stock.datatables'] );
    Route::get('adjustment_stock_search', ['uses' => 'Logistic\AdjustmentStockController@search', 'as' => 'adjustment_stock.search'] );
    Route::get('adjustment_stock_export', ['uses' => 'Logistic\AdjustmentStockController@export', 'as' => 'adjustment_stock.export'] );

    Route::get('writeoff/{id}', ['uses' => 'Logistic\InventoryController@writeoff','as' => 'inventory.writeoff']);
    Route::post('writeoff_store', ['uses' => 'Logistic\InventoryController@storeWriteoff','as' => 'inventory.writeoff.store']);
    Route::get('writeoff_print/{id}', ['uses' => 'Logistic\InventoryController@getPrintWriteoff', 'as' => 'inventory.writeoff.print'] );

    Route::resource('write_off', 'Logistic\WriteOffController')->except(['show']);
    Route::get('write_off_datatables', ['uses' => 'Logistic\WriteOffController@datatables', 'as' => 'write_off.datatables'] );
    Route::get('write_off_search', ['uses' => 'Logistic\WriteOffController@search', 'as' => 'write_off.search'] );
    Route::get('write_off_export', ['uses' => 'Logistic\WriteOffController@export', 'as' => 'write_off.export'] );

    Route::resource('ttb','Logistic\TtbController');
    Route::get('ttb_datatables', ['uses' => 'Logistic\TtbController@datatables', 'as' => 'ttb.datatables'] );
    Route::get('ttb_search', ['uses' => 'Logistic\TtbController@search', 'as' => 'ttb.search'] );
    Route::get('ttb_export', ['uses' => 'Logistic\TtbController@export', 'as' => 'ttb.export'] );
    Route::get('ttb_print/{id}/{type?}', ['uses' => 'Logistic\TtbController@print', 'as' => 'ttb.print'] );
    Route::post('ttb_delete', ['uses' => 'Logistic\TtbController@delete', 'as' => 'ttb.delete']);
    Route::post('ttb_publish/{id}', ['uses' => 'Logistic\TtbController@publish', 'as' => 'ttb.publish'] );
    Route::get('ttb_remove_item/{id}/{param?}', ['uses' => 'Logistic\TtbController@remove_item', 'as' => 'ttb.remove_item'] );
    Route::match(['get', 'post'], 'ttb_revision/{id}', ['uses' => 'Logistic\TtbController@revision', 'as' => 'ttb.revision']);

    Route::resource('conversion','Logistic\ConversionController');
    Route::get('conversion_datatables', ['uses' => 'Logistic\ConversionController@datatables', 'as' => 'conversion.datatables'] );
    Route::get('conversion_search', ['uses' => 'Logistic\ConversionController@search', 'as' => 'conversion.search'] );
    Route::get('conversion_export', ['uses' => 'Logistic\ConversionController@export', 'as' => 'conversion.export'] );
    Route::get('conversion_print/{id}', ['uses' => 'Logistic\ConversionController@print', 'as' => 'conversion.print'] );
    Route::post('conversion_delete', ['uses' => 'Logistic\ConversionController@delete', 'as' => 'conversion.delete']);
    Route::post('conversion_publish/{id}', ['uses' => 'Logistic\ConversionController@publish', 'as' => 'conversion.publish'] );

    Route::resource('transfer_in','Logistic\InventoryTransferInController');
    Route::get('transfer_in_datatables', ['uses' => 'Logistic\InventoryTransferInController@datatables', 'as' => 'transfer_in.datatables'] );
    Route::get('transfer_in_search', ['uses' => 'Logistic\InventoryTransferInController@search', 'as' => 'transfer_in.search'] );
    Route::get('transfer_in_export', ['uses' => 'Logistic\InventoryTransferInController@export', 'as' => 'transfer_in.export'] );
    Route::get('transfer_in_print/{id}', ['uses' => 'Logistic\InventoryTransferInController@print', 'as' => 'transfer_in.print'] );
    Route::post('transfer_in_delete', ['uses' => 'Logistic\InventoryTransferInController@delete', 'as' => 'transfer_in.delete']);
    Route::match(['get', 'post'], 'transfer_in_received', ['uses' => 'Logistic\InventoryTransferInController@received', 'as' => 'transfer_in.received']);
    Route::get('transfer_add', ['uses' => 'Logistic\InventoryTransferInController@add', 'as' => 'transfer_in.add'] );
    Route::get('transfer_add_datatables', ['uses' => 'Logistic\InventoryTransferInController@add_datatables', 'as' => 'transfer_in.add.datatables'] );

    Route::resource('transfer_out','Logistic\InventoryTransferOutController');
    Route::get('transfer_out_datatables', ['uses' => 'Logistic\InventoryTransferOutController@datatables', 'as' => 'transfer_out.datatables'] );
    Route::get('transfer_out_search', ['uses' => 'Logistic\InventoryTransferOutController@search', 'as' => 'transfer_out.search'] );
    Route::get('transfer_out_export', ['uses' => 'Logistic\InventoryTransferOutController@export', 'as' => 'transfer_out.export'] );
    Route::get('transfer_out_print/{id}', ['uses' => 'Logistic\InventoryTransferOutController@print', 'as' => 'transfer_out.print'] );
    Route::post('transfer_out_delete', ['uses' => 'Logistic\InventoryTransferOutController@delete', 'as' => 'transfer_out.delete']);
    Route::match(['get', 'post'], 'transfer_out_approval', ['uses' => 'Logistic\InventoryTransferOutController@approval', 'as' => 'transfer_out.approval']);

    Route::resource('return_out','Logistic\ReturnOutController');
    Route::get('return_out_datatables', ['uses' => 'Logistic\ReturnOutController@datatables', 'as' => 'return_out.datatables'] );
    Route::get('return_out_search', ['uses' => 'Logistic\ReturnOutController@search', 'as' => 'return_out.search'] );
    Route::get('return_out_export', ['uses' => 'Logistic\ReturnOutController@export', 'as' => 'return_out.export'] );
    Route::get('return_out_print/{id}', ['uses' => 'Logistic\ReturnOutController@print', 'as' => 'return_out.print'] );
    Route::post('return_out_delete', ['uses' => 'Logistic\ReturnOutController@deleteReturn', 'as' => 'return_out.delete']);
    Route::get('return_out_popup/{id}', ['uses' => 'Logistic\ReturnOutController@popup', 'as' => 'return_out.popup'] );

    Route::resource('return_in','Logistic\ReturnInController');
    Route::get('return_in_datatables', ['uses' => 'Logistic\ReturnInController@datatables', 'as' => 'return_in.datatables'] );
    Route::get('return_in_search', ['uses' => 'Logistic\ReturnInController@search', 'as' => 'return_in.search'] );
    Route::get('return_in_export', ['uses' => 'Logistic\ReturnInController@export', 'as' => 'return_in.export'] );
    Route::get('return_in_print/{id}', ['uses' => 'Logistic\ReturnInController@print', 'as' => 'return_in.print'] );
    Route::post('return_in_delete', ['uses' => 'Logistic\ReturnInController@deleteReturn', 'as' => 'return_in.delete']);

    Route::get('return_in_approve/{id}', ['uses' => 'Logistic\ReturnInController@approve', 'as' => 'return_in.approve'] );
    Route::post('return_in_approve', ['uses' => 'Logistic\ReturnInController@approve_store', 'as' => 'return_in.approve.store'] );

    Route::get('return_in_list', ['uses' => 'Logistic\ReturnInController@list', 'as' => 'return_in.list'] );
    Route::get('return_in_list_datatabels', ['uses' => 'Logistic\ReturnInController@listDatatables', 'as' => 'return_in.list.datatables'] );

    Route::get('get_lpb', ['uses' => 'Logistic\LpbController@getLpb'] );
    Route::get('get_spb', ['uses' => 'Logistic\SpbController@getSpb'] );
    Route::get('get_spb_bpb', ['uses' => 'Logistic\SpbController@getSpbBpb'] );
    Route::get('get_bpb', ['uses' => 'Logistic\BpbController@getSpb'] );

    Route::resource('insurance_cargo', 'Logistic\InsuranceCargoController', ['parameters' => ['create' => 'id']]);
    Route::get('insurance_cargo_datatables', ['uses' => 'Logistic\InsuranceCargoController@datatables', 'as' => 'insurance_cargo.datatables'] );
    Route::get('insurance_cargo_spb', ['uses' => 'Logistic\InsuranceCargoController@list', 'as' => 'insurance_cargo.list'] );
    Route::post('insurance_cargo_delete', ['uses' => 'Logistic\InsuranceCargoController@delete', 'as' => 'insurance_cargo.delete']);
    Route::get('insurance_cargo_print/{id}/{type}', ['uses' => 'Logistic\InsuranceCargoController@print', 'as' => 'insurance_cargo.print'] );
    Route::post('insurance_cargo_export', ['uses' => 'Logistic\InsuranceCargoController@export', 'as' => 'insurance_cargo.export'] );
    Route::get('insurance_cargo_list_datatables', ['uses' => 'Logistic\InsuranceCargoController@listDatatables', 'as' => 'insurance_cargo.list.datatables'] );

    Route::resource('insurance_unit', 'Logistic\InsuranceUnitController', ['parameters' => ['create' => 'id']]);
    Route::get('insurance_unit_datatables', ['uses' => 'Logistic\InsuranceUnitController@datatables', 'as' => 'insurance_unit.datatables'] );
    Route::get('insurance_unit_spb', ['uses' => 'Logistic\InsuranceUnitController@list', 'as' => 'insurance_unit.list'] );
    Route::post('insurance_unit_delete', ['uses' => 'Logistic\InsuranceUnitController@delete', 'as' => 'insurance_unit.delete']);
    Route::get('insurance_unit_print/{id}/{type}', ['uses' => 'Logistic\InsuranceUnitController@print', 'as' => 'insurance_unit.print'] );
    Route::post('insurance_unit_export', ['uses' => 'Logistic\InsuranceUnitController@export', 'as' => 'insurance_unit.export'] );
    Route::get('insurance_unit_list_datatables', ['uses' => 'Logistic\InsuranceUnitController@listDatatables', 'as' => 'insurance_unit.list.datatables'] );

    Route::get('dpm_add', ['uses' => 'Logistic\PurchaseRequestController@form','as' => 'dpm.create']);
    Route::get('stock_opname', ['uses' => 'Logistic\StockOpnameController@index', 'as' => 'stock_opname'] );
    Route::get('stock_opname_datatables', ['uses' => 'Logistic\StockOpnameController@datatables', 'as' => 'stock_opname.datatables'] );
    Route::post('stock_opname_export', ['uses' => 'Logistic\StockOpnameController@export', 'as' => 'stock_opname.export'] );

});



/*
|------------------------------------------------------------------------------------
| Accounting
|------------------------------------------------------------------------------------
*/

Route::group(['prefix' => 'accounting', 'as' => 'accounting.', 'middleware'=>['auth']], function () {

    Route::resource('asset', 'Accounting\AssetController');
    Route::get('asset_datatables', ['uses' => 'Accounting\AssetController@datatables', 'as' => 'asset.datatables'] );
    Route::get('asset_print/{id}/{type}', ['uses' => 'Accounting\AssetController@print', 'as' => 'asset.print'] );

    Route::resource('asset_category', 'Accounting\AssetCategoryController');
    Route::get('asset_category_datatables', ['uses' => 'Accounting\AssetCategoryController@datatables', 'as' => 'asset_category.datatables'] );
    Route::get('asset_category_get/{id?}', ['uses' => 'Accounting\AssetCategoryController@get', 'as' => 'asset_category.get'] );

});


Route::get('/', [ 'middleware' => 'auth','uses' => 'DashboardController@index']);

Auth::routes();

