<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Assets;
use App\Models\Transactions;
use Illuminate\Support\Facades\DB;


class Desks extends Model
{
    
    static public function get_department()
    {
        return array(
            "ALL"=>"All Department",
            "IT"=>"IT",
            "DEV"=>"DEV",
            "HR"=>"HR",
            "OPR"=>"OPERATION",
            "ACC"=>"ACCOUNT",
            "SALES"=>"SALES",
            "ADM"=>"ADMIN",
            "MIS"=>"MIS",
            "QA"=>"QA",
            "SERVER"=>"SERVER",
            "SWITCH"=>"SWITCH",
            "FW"=>"FIREWALL",
            "DIR"=>"DIRECTOR",
            "CS"=>"CUSTOMER SUCCESS",
        );
    }
    static public function get_status()
    {
        return array(
            "ALL"=>"All",
            "0"=>"Un-Assign Desk",
            "1"=>"Assigned Desk",
        );
    }
    static public function get_history($id)
    {

        $res = [];
        $desk_id = $id;
        $desk_info = Desks::where("desk_name",$desk_id)->first();
        if($desk_info)
        {
            $res["info"] = $desk_info;
            $res["assets"] = Assets::select("assets.*","asset_categories.name as category_name","brands.name as brand_name")->leftjoin('asset_categories', 'asset_categories.id', '=', 'assets.asset_type')->leftjoin('brands', 'brands.id', '=', 'assets.asset_brand')->where(["assets.desk_id"=>$desk_info->id,"assets.is_assigned"=>1])->get();
            // $res["history"] = Transactions::where(["desk_id"=>$desk_info->id])->get();
            $res["history"] = DB::table('transactions')->select("transactions.*","desks.*","assets.*","users.first_name as first_name","users.last_name as last_name")
            ->leftjoin('desks', 'desks.id', '=', 'transactions.desk_id')
            ->leftjoin('assets', 'assets.id', '=', 'transactions.asset_id')
            ->leftjoin('users', 'users.id', '=', 'transactions.emp_id')
            ->where('transactions.desk_id',$desk_info->id)
            ->get();
            return $res;
         }
         else
         {
            return false;
         }
    }
    static public function get_stat()
    {
        $stat = ["all"=>"","assigned"=>0,"maintenance"=>0,"backup"=>0];
        $stat["all"] = Desks::count();
        $stat["assigned"] = Desks::where(["status"=>1])->count();
        $stat["backup"] = Desks::where(["status"=>0])->count();
        $stat["maintenance"] = Desks::where(["status"=>2])->count();
        return $stat;
    }
}
