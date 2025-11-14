<?php

namespace App\Http\Controllers\inventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Assets;
use App\Models\Brand;
use App\Models\asset_category;
use App\Models\Transactions;
use App\Models\Users;

class AssetController extends Controller
{
    public function view($id,Request $request)
    {
        $get["type"] = $request->input("type")?$request->input("type"):"ALL";
        $get["status"] = $request->input("status")?$request->input("status"):"ALL";
        if($get["type"]!=null)
        {
            $assets = Assets::get_filter($id,$get["type"],$get["status"]);
        }
        else
        {
            $get["type"] = "ALL";
            $get["type"] = "ALL";
            $assets = Assets::get_filter($id,"ALL","ALL"); 
        }
            $root = asset_category::find($id);
            $status = Assets::get_status()[$root->type];
            $category = asset_category::where("root_id",$id)->get();
            $type = asset_category::where("is_root",1)->get();
            $brand = Assets::get_brand();
            return view('admin.dash.assets',["title"=>"asset","id"=>$id,"name"=>"asset","assets"=>$assets,"type"=>$type,"get"=>$get,"category"=>$category,"status"=>$status,"brand"=>$brand]);
    }
    public function add(Request $request)
    {
        if($request->ismethod("post"))
        {
            $res = $request->validate([
                "type"=>"required|exists:asset_categories,id",
                "brand"=>"required|exists:brands,id",
                "ownership"=>"required",
                "model"=>"required",
                "remarks"=>"",
                "warranty"=>"required",
                "warranty_expire"=>"",
                "number_of_asset"=>"required",
                "ref_no"=>"",
                "serial_no"=>"",
                "purchase_date"=>"",
                "purchase_amt"=>""
            ]);
            $category = asset_category::find($res['type']);
            $brand = Brand::find($res['brand']);
            $brands = strtoupper($brand->label=="NA"?"":"-".$brand->label);
            $prefix = "ZNXINFO-".strtoupper($category->label).$brands."-";
            if($res['number_of_asset'] > 0)
            {
                $index = $res["number_of_asset"];
                $max = Assets::where(["asset_type"=>strtoupper($res['type']),"asset_brand"=>strtoupper($res['brand'])])->max("asset_number");
                $range = $max+$index;
                $i = $max+1;
                $start = $i;
                for($i; $i <= $range;$i++)
                {
                    $id = $prefix.$i;
                    if(Assets::where("asset_name",$id)->first()==false)
                    {
                        $desk = new Assets();
                        $desk->asset_name = $id;
                        $desk->asset_number = $i;
                        $desk->remarks = $res['remarks'];
                        $desk->asset_type = $res['type'];
                        $desk->model = $res['model'];
                        $desk->ownership = $res['ownership'];
                        $desk->root_id = $category->root_id;
                        $desk->asset_brand = strtoupper($res['brand']);
                        $desk->is_warranty = strtoupper($res['warranty']);
                        if($desk->is_warranty==1)
                        {
                            $desk->warranty_expire_on = strtoupper($res['warranty_expire']);
                        }
                        $desk->purchase_date = strtoupper($res['purchase_date']);
                        $desk->purchase_amt = strtoupper($res['purchase_amt']!=""?$res['purchase_amt']:0);
                        $desk->ref_no = strtoupper($res['ref_no']);
                        $desk->serial_no = strtoupper($res['serial_no']);
                        $desk->status = 0;
                        $desk->save();
                    }
                }
            $msg = "Asset Create From ".$prefix.$start." - ".$prefix.$range;
             return redirect(route('asset_view',$category->root_id))->with('success', $msg);
            }
            else
            {
                return view("admin.dash.addasset",["title"=>"asset","is_error"=>true,"error"=>"Please Select Valid Range"]);    
            }
        }
        else
        {
            $category = asset_category::where("is_root",1)->get();
            $type = asset_category::where("is_root",0)->get();
            $brand = Brand::all();
            return view("admin.dash.addasset",["title"=>"asset","type"=>$type,"brand"=>$brand,"category"=>$category]);
        }
    }
    public function all(Request $request)
    {

        $category = asset_category::where("is_root",1)->get();
        return view('admin.dash.asset_manage',["title"=>"asset","category"=>$category]);   
    }
    public function history($id,$asset_id,Request $request)
    {
        $category = asset_category::find($id);
        $asset = Assets::find($asset_id);
        if($request->ismethod("post"))
        {
                $from = $request->validate([
                "change_status"=>"",
                "assign_asset"=>""
                ]);    
                if(isset($from['change_status']))
                {
                    $res = $request->validate([
                        "status"=>"required",
                        "ticket"=>""
                    ]);
                    $asset->status = $res['status'];
                    $asset->save();
                    $msg = "Asset Status Updated Successfully";
                    Transactions::create_txn($asset->status==1?6:5,0,$asset_id,0,$res['ticket']==null?"":$res['ticket']);
                    return redirect("main/assets/$id/manage/$asset_id")->with('success', $msg);
                }
                elseif(isset($from['assign_asset']))
                {
                    $res = $request->validate([
                        "emp_id"=>"required",
                    ]);
                    if($asset->status==0)
                    {
                    $asset->status = 1;
                    $asset->emp_id = $res['emp_id'];
                    $asset->save();
                    $msg = "Asset Status Updated Successfully";
                    Transactions::create_txn(7,0,$asset_id,0,"");
                    return redirect("main/assets/$id/manage/$asset_id")->with('success', $msg);
                    }
                    else
                    {
                        return redirect("main/assets/$id/manage/$asset_id")->with('error', "Asset is already in use");
                    }
                }
                else
                {
                $res = $request->validate([
                    "remarks"=>"",
                    "warranty"=>"required",
                    "warranty_expire"=>"",
                    "ref_no"=>"",
                    "serial_no"=>"",
                    "model"=>"",
                    "ownership"=>"",
                    "purchase_date"=>"",
                    "purchase_amt"=>""
                ]);
                    $asset->ref_no = strtoupper($res['ref_no']);
                    $asset->serial_no = strtoupper($res['serial_no']);
                    $asset->purchase_date =strtoupper($res['purchase_date']);
                    $asset->purchase_amt = strtoupper($res['purchase_amt']);
                    $asset->model =$res['model'];
                    $asset->ownership = $res['ownership'];
                    $asset->is_warranty = strtoupper($res['warranty']);
                    if($asset->is_warranty==1)
                    {
                        $asset->warranty_expire_on = strtoupper($res['warranty_expire']);
                    }
                    else
                    {
                        $asset->warranty_expire_on = null;
                    }
                    $asset->remarks = strtoupper($res['remarks']);
                    $asset->save();
                    $msg = "Asset Updated Successfully";
                    return redirect("main/assets/$id/manage/$asset_id")->with('success', $msg);
                }
                // }
                // else
                //     {
                //     return redirect("inventory/main/assets/$id/view/");

                // }
        }
        else
        {
            $assetsInfo = Assets::get_history($asset_id);
            if($assetsInfo==false)
            {
                return redirect("main/assets/$id/view/");
            }
            $type = Assets::get_type();
            $brand = Assets::get_brand();
            $txn = Transactions::get_txn_type();
            $employee = Users::where(["status"=>1,"role"=>"1"])->get();
            return view('admin.dash.manageasset',["title"=>"asset","assets"=>$assetsInfo,"asset_id"=>$asset_id,"id"=>$id,"type"=>$type,"brand"=>$brand,"txn"=>$txn,"category"=>$category,"employees"=>$employee]);   

        }
    }
}
