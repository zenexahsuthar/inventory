<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transactions;

class Assets extends Model
{
    static public function get_brand()
    {
        return array(
            "ALL"=>"All Brand",
            "HP"=>"HP",
            "DL"=>"DELL",
            "ACR"=>"ACER",
            "PUNTA"=>"PUNTA",
            "LNV"=>"LENOVO",
            "ASUS"=>"ASUS",
            "LOGI"=>"Logitech",
            "OTH"=>"Others"
           
        );
    }
    static public function get_type()
    {
        return array(
            "ALL"=>"All Type",
            "DT"=>"DESKTOP",
            "HDM"=>"HDMI",
            "MN"=>"MONITOR",
            "KB"=>"KEYBOARD",
            "MS"=>"MOUSE",
            "LB"=>"LAN CABLE",
            "WR"=>"Wifi Receiver",
        );

    }
     static public function get_status()
    {
        return array(
            "0"=>array(
               "ALL"=>["label"=>"All","bg"=>"bg-gray-200","text"=>"text-gray-800"],
                "0"=>["label"=>"In Backup","bg"=>"bg-gray-200","text"=>"text-gray-800"],
                "1"=>["label"=>"Running","bg"=>"bg-green-600","text"=>"text-gray-50"],
                "2"=>["label"=>"Under maintenance","bg"=>"bg-green-600","text"=>"text-gray-200"],
                "3"=>["label"=>"Scarped","bg"=>"bg-gray-200","text"=>"text-gray-800"],
            ),
            "1"=>array(
               "ALL"=>["label"=>"All","bg"=>"bg-gray-200","text"=>"text-gray-800"],
                "0"=>["label"=>"In Backup","bg"=>"bg-gray-200","text"=>"text-gray-800"],
                "1"=>["label"=>"In Use","bg"=>"bg-green-600","text"=>"text-gray-200"],
                "2"=>["label"=>"Under maintenance","bg"=>"bg-yellow-600","text"=>"text-gray-200"],
                "3"=>["label"=>"Scarped","bg"=>"bg-red-600","text"=>"text-gray-200"],
            ),
            "2"=>array(
                "ALL"=>["label"=>"All","bg"=>"bg-gray-200","text"=>"text-gray-800"],
                "0"=>["label"=>"In Stock","bg"=>"bg-green-600","text"=>"text-gray-200"],
                "1"=>["label"=>"Assigned","bg"=>"bg-gray-200","text"=>"text-gray-800"],
            ),
        );
    }
    static public function get_filter($root_id,$type,$status)
    {
       $res = DB::table('assets')->select("assets.*","desks.desk_name","asset_categories.name as category_name","brands.name as brand_name")->leftjoin('desks', 'desks.id','=','assets.desk_id')->leftjoin('asset_categories','asset_categories.id', '=','assets.asset_type')->leftjoin('brands','brands.id', '=','assets.asset_brand');
        if($type=="ALL")
        {
            if($status=="ALL")
            {
                $res->where(["assets.root_id"=>$root_id]);
                // return DB::table('assets')->select("assets.*","desks.desk_name","asset_categories.name as category_name","brands.name as brand_name")->leftjoin('desks', 'desks.id','=','assets.desk_id')->leftjoin('asset_categories','asset_categories.id', '=','assets.asset_type')->leftjoin('brands','brands.id', '=','brands.asset_brand')->where(["assets.root_id"=>$root_id])->get();       
            }
            else
            {
                $res->where(['assets.status'=>$status,"assets.root_id"=>$root_id]);
                // return DB::table('assets')->select("assets.*","desks.desk_name","asset_categories.name as category_name","brands.name as brand_name")->leftjoin('desks', 'desks.id','=','assets.desk_id')->leftjoin('asset_categories','asset_categories.id', '=','assets.asset_type')->leftjoin('brands','brands.id', '=','brands.asset_brand')->where(['assets.status'=>$status,"assets.root_id"=>$root_id])->get();
            }
        }
        else
        {
            if($status=="ALL")
            {
                $res->where(['assets.asset_type'=>$type,"assets.root_id"=>$root_id]);
                // return DB::table('assets')->select("assets.*","desks.desk_name","asset_categories.name as category_name","brands.name as brand_name")->leftjoin('desks', 'desks.id','=','assets.desk_id')->leftjoin('asset_categories','asset_categories.id', '=','assets.asset_type')->leftjoin('brands','brands.id', '=','brands.asset_brand')->where(['assets.asset_type'=>$type,"assets.root_id"=>$root_id])->get();
            }
            else
            {
                $res->where(['assets.asset_type'=>$type,"assets.status"=>$status,"assets.root_id"=>$root_id]);
                // return DB::table('assets')->select("assets.*","desks.desk_name","asset_categories.name as category_name","brands.name as brand_name")->leftjoin('desks', 'desks.id','=','assets.desk_id')->leftjoin('asset_categories','asset_categories.id', '=','assets.asset_type')->leftjoin('brands','brands.id', '=','brands.asset_brand')->where(['assets.asset_type'=>$type,"assets.status"=>$status,"assets.root_id"=>$root_id])->get();
            }
        } 
        return $res->get();
    }

    static public function get_filter_all($root_id,$status)
    {
        if($status=="ALL")
        {
            return DB::table('assets')->select("assets.*","desks.desk_name","asset_categories.name as category_name")->leftjoin('desks', 'desks.id','=','assets.desk_id')->leftjoin('asset_categories','asset_categories.id', '=','assets.asset_type')->where(['assets.root_id'=>$root_id])->get();       
        }
        else
        {
            return DB::table('assets')->select("assets.*","desks.desk_name","asset_categories.name as category_name")->leftjoin('desks', 'desks.id','=','assets.desk_id')->leftjoin('asset_categories','asset_categories.id', '=','assets.asset_type')->where(['assets.root_id'=>$root_id,"assets.status"=>$status])->get();
        }
            // ->where('.desk_id',$desk_info->id)          
    }

     static public function get_history($id)
    {

        $res = [];
        $asset_info = Assets::where("id",$id)->first();
        if($asset_info)
        {
            $res["info"] = $asset_info;
            $res["history"] = DB::table('transactions')->select("transactions.*","desks.*","assets.*","users.first_name","users.last_name")
            ->leftjoin('desks', 'desks.id', '=', 'transactions.desk_id')
            ->leftjoin('assets', 'assets.id', '=', 'transactions.asset_id')
            ->leftjoin('users', 'users.id', '=', 'transactions.emp_id')
            ->where('transactions.asset_id',$asset_info->id)->orderBy('transactions.id', 'DESC')
            ->get();
            return $res;
         }
         else
         {
            return false;
         }
    }
    static public function get_assets($desk_id,$status)
    {
        return Assets::select("assets.*","asset_categories.name as category_name","brands.name as brand_name")->leftjoin('asset_categories','asset_categories.id', '=','assets.asset_type')->leftjoin('brands','brands.id', '=','assets.asset_brand')->where(["assets.status"=>$status,"assets.desk_id"=>$desk_id])->get();
    }
    static public function get_stat()
    {
        $stat = ["all"=>"","assigned"=>0,"maintenance"=>0,"backup"=>0];
        $stat["all"] = Assets::count();
        $stat["assigned"] = Assets::where(["status"=>1])->count();
        $stat["maintenance"] = Assets::where(["status"=>2])->count();
        $stat["backup"] = Assets::where(["status"=>0])->count();
        return $stat;
    }
}
