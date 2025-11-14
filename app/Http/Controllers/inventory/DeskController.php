<?php

namespace App\Http\Controllers\inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Desks;
use App\Models\Assets;
use App\Models\asset_category;
use App\Models\Transactions;
use App\Models\Users;

class DeskController extends Controller
{
    public function get(Request $request)
    {
        $get["department"] =null;
        $get["status"] = null;
        $get["department"] = $request->input("department");
        $get["status"] = $request->input("status");
        if($get["department"]!=null)
        {
            if($get["department"]=="ALL")
            {
                if($get["status"]="ALL")
                {
                    $desks = Desks::all();
                }
                else
                {
                    $desks = Desks::where(['status'=>$get["status"]])->get();
                }
            }
            else    
            {
                if($get["status"]=="ALL")
                {
                    $desks = Desks::where(['desk_department'=>$get["department"]])->get();
                }
                else
                {
                    $desks = Desks::where(['desk_department'=>$get["department"],"status"=>$get["status"]])->get();
                }
            }
        }
        else
        {
                $desks = Desks::all();
                
        }
            $department = Desks::get_department();
            $status = Desks::get_status();
            return view('admin.dash.desk',["title"=>"desk","name"=>"desk","desks"=>$desks,"departs"=>$department,"get"=>$get,"status"=>$status]);
    }
    public function add(Request $request)
    {
        if($request->ismethod("post"))
        {
            $res = $request->validate([
                "department"=>"required",
                "start_range"=>"required",
                "end_range"=>"required"
            ]);
            $prefix = "ZNXINFO-".strtoupper($res['department'])."-";
            if($res['start_range'] <= $res['end_range'])
            {
                $i = $res["start_range"];
                $erange = $res["end_range"];
                for($i; $i <= $erange;$i++)
                {
                    $id = $prefix.$i;
                    if(Desks::where("desk_name",$id)->first()==false)
                    {
                        $desk = new Desks();
                        $desk->desk_name = $id;
                        $desk->desk_number = $i;
                        $desk->desk_department = strtoupper($res['department']);
                        $desk->status = 0;
                        $desk->save();
                    }

                }
             return redirect('main/desk');
            }
            else
            {
                return view("admin.dash.adddesk",["title"=>"desk","is_error"=>true,"error"=>"Please Select Valid Range"]);    
            }
        }   
        else
        {
            return view("admin.dash.adddesk",["title"=>"desk","is_error"=>true]);
        }
    }
    public function manage($id,Request $request)
    {
        $desksInfo = Desks::get_history($id);
        $type = Assets::get_type();
        $brand = Assets::get_brand();
        $txn = Transactions::get_txn_type();
        return view('admin.dash.managedesk',["title"=>"desk","name"=>"desk","desk"=>$desksInfo,"desk_id"=>$id,"type"=>$type,"brand"=>$brand,"txn"=>$txn]);   
    }
    public function assign_assets($id,Request $request)
    {
        if($request->ismethod("POST"))
        {
            $res = $request->validate([
                "type"=>"required",
                "assets"=>"required",
                "ticket"=>"required"
            ]);
            $desk = Desks::where("desk_name",$id)->first();
            if($desk)
            {
                // assign to desk
                foreach($res["type"] as $index=>$asset)
                {
                    DeskController::assign_asset($desk->id,$res["assets"][$index],$res["ticket"]);
                }
             return redirect('main/desk/manage/'.$id);
            }
            else
            {
                return redirect('main/desk');
            }
        }
        else
        {
            $assets = json_encode(Assets::select("assets.*","asset_categories.name as category_name")->leftjoin('asset_categories','asset_categories.id', '=','assets.asset_type')->where(["status"=>0])->get());
            $type = asset_category::where(["type"=>1,"is_root"=>0])->get();
            return view('admin.dash.assignassets',["title"=>"desk","assets"=>$assets,"type"=>$type,"desk_id"=>$id]);    
        }
    }
    //  internal function
    private function assign_asset($desk_id,$asset_name,$ticket)
    {
        $asset_obj = Assets::where("asset_name",$asset_name)->first();
        if($asset_obj && $asset_obj->status==0)
        {
            $asset_obj->desk_id = $desk_id;
            $asset_obj->status = 1;
            $asset_obj->is_assigned = 1;
            $asset_obj->save();
            //  transcation query
            Transactions::create_txn(1,$desk_id,$asset_obj->id,0,$ticket);
        }
    }
     private function unassign_asset($asset_id,$desk_id,$ticket_no,$status)
    {
        $asset_obj = Assets::where("id",$asset_id)->first();
        if($asset_obj && $asset_obj->status==1)
        {
            $asset_obj->desk_id = 0;
            $asset_obj->status = $status;
            $asset_obj->is_assigned = 0;
            $asset_obj->save();
            Transactions::create_txn(2,$desk_id,$asset_obj->id,0,$ticket_no);
        }
    }
    public function unassign_assets($id,Request $request)
    {
        $desk = Desks::where("desk_name",$id)->first();
        if($desk)
        {
            if($request->ismethod("POST"))
            {
                $res = $request->validate([
                    "asset"=>"required",
                    "ticket"=>"required",
                    "status"=>"required"
                ]);
                
                $assets = $res["asset"];
                for($i = 0; $i < count($assets);$i++)
                {
                    $asset = Assets::find($assets[$i]);
                    if($asset!=false)
                    {
                        DeskController::unassign_asset($asset->id,$desk->id,$res["ticket"],$res["status"]);
                    }
                }
                 return redirect('main/desk/manage/'.$id);
            }
            else
            {
                $brand = Assets::get_brand();
                $asset = Assets::get_assets($desk->id,1);
                return view('admin.dash.unassignassets',["title"=>"desk","name"=>"desk","assets"=>$asset,"desk"=>$desk,"brand"=>$brand]);   
            }
        }
        else
        {
            return redirect('main/desk');
        }
    }
    public function assign_desk($id,Request $request)
    {
        $desk = Desks::where("desk_name",$id)->first();
        if($desk)
        {
            if($request->ismethod("POST"))
            {
                $res = $request->validate([
                "emp_id"=>"required",
                "ticket"=>"required" 
                ]);
                $emp = Users::where(["id"=>$res["emp_id"],"desk_id"=>0,"status"=>1])->first();
                if($emp)
                {
                    $desk->status = 1;
                    $desk->save();
                    Transactions::create_txn(3,$desk->id,0,$emp->id,$res["ticket"]);
                    $emp->desk_id = $desk->id;
                    $emp->save();
                    return redirect('main/desk/manage/'.$id);
                }
            }
            else
            {
                $emp = Users::where(["status"=>1,"desk_id"=>0,"role"=>1])->get();
                return view('admin.dash.assigndesk',["title"=>"desk","name"=>"desk","emp"=>$emp,"desk"=>$desk]);   
            }
        }
        else
        {
            return redirect('main/desk');
        }
    }
     public function unassign_desk($id,Request $request)
    {
        $desk = Desks::where("desk_name",$id)->first();
        if($desk)
        {
            if($request->ismethod("POST"))
            {
                echo __LINE__."|";
                $res = $request->validate([
                "emp_id"=>"required",
                "ticket"=>"required" 
                ]);
                print_r($res);
                echo __LINE__."|";
                $emp = Users::find(id: $res["emp_id"]);
                if($emp)
                {
                    $desk->status = 0;
                    $desk->save();
                    Transactions::create_txn(4,$desk->id,0,$emp->id,$res["ticket"]);
                    $emp->desk_id = 0;
                    $emp->save();
                    return redirect('main/desk/manage/'.$id);
                }
                else
                {
                    return redirect('main/desk/manage/'.$id);
                }
            }
            else
            {
                $emp = Users::where(["desk_id"=>$desk->id,"role"=>1])->get();
                return view('admin.dash.unassigndesk',["title"=>"desk","name"=>"desk","emp"=>$emp,"desk"=>$desk]);   
            }
        }
        else
        {
            return redirect('main/desk');
        }
    }
}
