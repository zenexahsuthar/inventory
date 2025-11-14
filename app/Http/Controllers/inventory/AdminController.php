<?php

namespace App\Http\Controllers\inventory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\asset_category;
use App\Models\Assets;
use App\Models\Desks;
use App\Models\Brand;

class AdminController extends Controller
{
    public function dashboard()
    {
        $desk = Desks::get_stat();
        $assets = Assets::get_stat();
        return view("admin.dash.dashboard",["title"=>"dash","desk_stat"=>$desk,"asset_stat"=>$assets]);
    }
    public function ticket()
    {
        return view("admin.dash.ticket",["title"=>"ticket"]);
    }
    public function category(Request $request)
    {
        if($request->isMethod('post')){
            $res = $request->validate([
                'name'=>'required',
                'type'=>'required',
                'label'=>'required|unique:asset_categories',
                'root_id'=>'required'
            ]);
            $data = $res;
            $category = asset_category::create([
                'name'=>$data['name'],
                'type'=>$data['type'],
                'label'=>$data['label']!=''?$data['label']:"NA",
                'is_root'=>$data['root_id']==0?1:0,
                'root_id'=>$data['root_id']!=0?$data['root_id']:0
            ]);
            return redirect()->back()->with('success','Category added successfully');
        }   
        $data = asset_category::leftjoin('asset_categories as ac2','ac2.id','=','asset_categories.root_id')
                ->select('asset_categories.*','ac2.name as parent_name')
                ->get();
        return view("admin.dash.category",["title"=>"category","data"=>$data]);
    }
     public function brand(Request $request)
    {
        if($request->isMethod('post')){
            $res = $request->validate([
                'name'=>'required|unique:brands',
                'label'=>'required|unique:brands'
            ]);
            $data = $res;
            $category = Brand::create([
                'name'=>$data['name'],
                'label'=>$data['label']
            ]);
            return redirect()->back()->with('success','Brand added successfully');
        }   
        $data = Brand::all();
        return view("admin.dash.maker",["title"=>"category","data"=>$data]);
    }
    public function remove_brand($id)
    {
        $brand = Brand::find($id);
        if($brand){
            if(Assets::where("asset_brand",$id)->count()==0)
            {
                $brand->delete();
            }
            else
            {
                return redirect()->back()->with('error','Category cannot be deleted because it is assigned to some assets');
            }
            return redirect()->back()->with('success','Category deleted successfully');
        }
        else
        {
            return redirect()->back()->with('error','Brand not exist');
        }
        return redirect()->back()->with('error','Category cannot be deleted because it has sub-categories');
    }
    public function remove_category($id)
    {
        $categorys = asset_category::where("root_id",$id)->first();
        if(!$categorys){
            $category = asset_category::find($id);
            if(Assets::where("asset_type",$id)->count()==0)
            {
                $category->delete();
            }
            else
            {
                return redirect()->back()->with('error','Category cannot be deleted because it is assigned to some assets');
            }
            return redirect()->back()->with('success','Category deleted successfully');
        }
        return redirect()->back()->with('error','Category cannot be deleted because it has sub-categories');
    }
    public function logout()
    {
        Session::flush();
        return redirect(route("auth"));
    }

}
