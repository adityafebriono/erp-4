<?php

namespace App\Http\Controllers\Master;

use App\Models\Company;
use App\Models\Project;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use File;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use Box\Spout\Writer\Style\StyleBuilder;

class ProjectController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:setting_company');
    }

    /**
     * Display a listing of Project.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
      
        $id = Hashids::decode($request->id);
        $company = Company::findOrFail($id['0']);
        
        return view('master.project.index', compact('company'));
    }


    public function datatables($company_id)
    {
      
        $result = DB::table('projects')
        ->where('company_id',$company_id);

       return  DataTables::of($result)
        ->editColumn('status', function ($result) {
            if($result->status == 1){
                $status = "<span class='badge badge-success'>Active</span>";
            }else{
                $status = "<span class='badge badge-danger'>Deactive</span>";
            }
            return $status;
        }) 
        ->addColumn('action', function ($result) {
            $url_edit = "<a href='".route('project.edit', ['id' => $result->id, 'company_id' => Hashids::encode($result->company_id)])."' title='".trans('app.edit_title')."' data-toggle='tooltip' class='btn btn-outline'><span class='ti-pencil icon-lg'></span> </a>";  
            $url_delete = "<form class='delete' action='".route('project.delete', ['id' => $result->id, 'company_id' => Hashids::encode($result->company_id)])."' method='POST'>
                                ".csrf_field()."
                                <button class='btn btn-outline text-danger' title='".trans('app.delete_title')."' data-toggle='tooltip'><i class='ti-trash icon-lg'></i></button>
                            </form>";
            return
                '<div class="btn-group">'
                 .$url_edit .$url_delete.
                '</div>';
        }) 
        ->editColumn('updated_at', function ($result) {
            return $result->updated_at ? with(new Carbon($result->updated_at))->format('m/d/Y') : '';
        })
        ->escapeColumns([])
        ->make(true);

    }



    /**
     * Show the form for creating new Project.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
       
        $id = Hashids::decode($request->id);
        $company = Company::findOrFail($id['0']);

        return view('master.project.create', compact('company'));
    }

    /**
     * Store a newly created Project in storage.
     *
     * @param  \App\Http\Requests\StoreProjectsRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (! Gate::allows('setting_company')) {
            return abort(401);
        }

        $project = Project::create($request->all());

        return redirect()->route('project.index',['id'=> Hashids::encode($request->company_id)])->with(['success' => 'Add was successful!']);
    }


    /**
     * Show the form for editing Project.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, Request $request)
    {
      
        $company_id = Hashids::decode($request->company_id);
        $company = Company::findOrFail($company_id['0']);

        $project = Project::findOrFail($id);

        return view('master.project.edit', compact('project','company'));
    }

    /**
     * Update Project in storage.
     *
     * @param  \App\Http\Requests\  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
       
        $project = Project::findOrFail($id);
        $project->update($request->all());

        return redirect()->route('project.index',['id'=> Hashids::encode($request->company_id)])->with(['success' => 'Edit was successful!']);
        
    }

    /**
     * Remove Project from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id, Request $request)
    {
        $project  = Project::findOrFail($id);
        $project->delete();
        return redirect()->route('project.index',['id'=> Hashids::encode($request->company_id)])->with(['success' => 'Delete was successful!']);

    }

    public function delete(Request $request)
    {

        $group  = Project::findOrFail($request->id);
        $group->delete();
        return redirect()->route('project.index',['id'=> $request->company_id])->with(['success' => 'Delete was successful!']);

    }

    public function getItem($id = null)
    {
        if($id != null){
            return Project::where('company_id',$id)->get()->pluck('name', 'id');
        }else{
            return Project::get()->pluck('name', 'id');
        }
    }


    public function export(Request $request)
    {

        $id = Hashids::decode($request->id);
        $company_id = $id['0'];
        
        $query = Project::where('projects.company_id',$company_id)
        ->orderBy('projects.name','ASC')
        ->get();

        if( $query->isEmpty() ){
            return redirect()->route('project.index',['id'=> $request->id])->with(['error' => 'Tidak terdapat data untuk di Export']);
        }else{
            $style = (new StyleBuilder())
            ->setFontBold()
            ->build();

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="your_name.xls"');
            header('Cache-Control: max-age=0');
            return (new FastExcel($query))->headerStyle($style)->download('Master-Cost-Centre'.date('d-m-Y').'.xlsx', function ($query ) {
                return [
                    'Kode'          => $query->code,
                    'Nama'          => $query ->name,
                    'Status'          => ($query->status == '1' ? 'Aktif' : 'Non Aktif')
                ];
            });
        }

    }


    public function import(Request $request){
        if($request->isMethod('get')){
            $id     = Hashids::decode($request->id);
            $company= Company::findOrFail($id['0']);
            return view('master.project.upload', compact('company'));
        }else{

            $this->validate($request, array(
                'file'      => 'required'
            ));
        
            if($request->hasFile('file')){
                $extension = File::extension($request->file->getClientOriginalName());
                if ($extension == "xlsx" || $extension == "xls" || $extension == "csv") {
                    
                    $path = $request->file('file')->store('excel-files');
                    try{
                        $users = (new FastExcel)->import(storage_path('app/public/' . $path), function ($line) use ($request) {
                            return Project::firstOrCreate([
                                'code'          => strtoupper($line['code']),
                                'name'          => strtoupper($line['name']),
                                'company_id'    => $request->company_id,
                                'created_by'    => Auth::user()->id,
                                'status'        => 1
                            ]);
                        });
                    } catch (\Exception $e) {
                        return redirect()->back()
                        ->withInput($request->input())  
                        ->withErrors(['error' => $e->getMessage()]);
                    }
                    return redirect()->route('project.index',['id'=> Hashids::encode($request->company_id)])->with(['success' => 'Success inserting the data..']);
        
                } else {
                    return redirect()->route('project.upload',['id'=> Hashids::encode($request->company_id)])->with(['error' =>' File is a '.$extension.' file.!! Please upload a valid xls/csv file..!!']);
                }
            }
        }

    }


}
