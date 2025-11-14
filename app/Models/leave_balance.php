<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\offday;
use App\Models\users;
use App\Models\leave_alot_log;

class Leave_balance extends Model
{
    static public function get_balance($emp_id=USER_ID)
    {
        $res = Leave_balance::where(['emp_id'=>$emp_id])->get();
        $earn_cr_leave = 0;
        $casual_cr_leave = 0;
        $sick_cr_leave = 0;
        $earn_dr_leave = 0;
        $casual_dr_leave = 0;
        $sick_dr_leave = 0;
        $history = [];
        foreach($res as $leave)
        {
            if($leave->txn_type == 1)
            {
                $history[] = $leave;
                switch($leave->leave_type)
                {
                    case 1:
                        $earn_cr_leave = $earn_cr_leave+$leave->credit;
                    break;
                        case 2:
                        $casual_cr_leave = $casual_cr_leave+$leave->credit;
                    break;
                        case 3:
                        $sick_cr_leave = $sick_cr_leave+$leave->credit;
                    break;
                }
            }
            else
            if($leave->txn_type==0)
            {
                $history[] = $leave;
                switch($leave->leave_type)
                {
                    case 1:
                        $earn_dr_leave = $earn_dr_leave+$leave->debit;
                    break;
                        case 2:
                        $casual_dr_leave = $casual_dr_leave+$leave->debit;
                    break;
                        case 3:
                        $sick_dr_leave = $sick_dr_leave+$leave->debit;
                    break;
                }
            }
        } 
        return ["history"=>$history,"balance"=>["earn_cr"=>$earn_cr_leave,"casual_cr"=>$casual_cr_leave,"sick_cr"=>$sick_cr_leave,"earn_dr"=>$earn_dr_leave,"casual_dr"=>$casual_dr_leave,"sick_dr"=>$sick_dr_leave]];
    }
    static public function request_leave($payload)
    {
        //  caclucate day
        // $date1=date_create($payload["startdate"]);
        // $date2=date_create($payload["enddate"]);
        $res = Leave_balance::get_balance();
        $days = Leave_balance::calaculate_off_day($payload["startdate"],$payload["enddate"]);
        switch($payload["leavetype"])
        {
            case 0:
                $req = ["payload"=>$payload,"day_details"=>$days];
                return Leave_balance::add_leave($req);
            break;
            case 1:
                $credit = $res["balance"]["earn_cr"]-$res["balance"]["earn_dr"];
                if($credit >=count($days["on_day"]))
                {
                    $req = ["payload"=>$payload,"day_details"=>$days];
                 return Leave_balance::add_leave($req);
                }
                else
                {
                    return false;
                }
            break;
            case 2:
                $credit = $res["balance"]["casual_cr"]-$res["balance"]["casual_dr"];
                if($credit >=count($days["on_day"]))
                {
                    $req = ["payload"=>$payload,"day_details"=>$days];
                    return Leave_balance::add_leave($req);
                }
                else
                {
                    return false;
                }
            break;
            case 3:
                $credit = $res["balance"]["sick_cr"]-$res["balance"]["sick_dr"];
                if($credit >=count($days["on_day"]))
                {
                    $req = ["payload"=>$payload,"day_details"=>$days];
                    return Leave_balance::add_leave($req);
                }
                else
                {
                    return false;
                }
            break;
        }
    }
    static private function add_leave($req)
    {
        $payload = $req["payload"];
        $day_details = $req["day_details"];
        $leave = new Leave_balance();
        $leave->txn_type = 0;
        $leave->emp_id = USER_ID;
        $leave->leave_type = $payload["leavetype"];
        $leave->debit = count($day_details["on_day"]);
        $leave->leave_day = count($day_details["on_day"]);
        $leave->start_date = $payload["startdate"];
        $leave->end_date = $payload["enddate"];
        $leave->status = 0;
        $leave->remark = $payload["remarks"];
        $leave->approved_by = 0;
        $leave->day_log = json_encode($day_details);
        $leave->save();
        return true;

    }
    static public function calaculate_off_day($startDate,$endDate)
    {    
        
        $day = ["holy_day"=>[],"off_day"=>[],"on_day"=>[]];
        $currentDate =  date_create($startDate);
        $endDateObj =  date_create($endDate);
        while ($currentDate <= $endDateObj) {
            $dayOfWeek = $currentDate->format('l');
            if($dayOfWeek === 'Saturday' || $dayOfWeek === 'Sunday') {
                $day["off_day"][] = $currentDate->format('Y-m-d');
            }
            else
            {
                if(offday::where("date",$currentDate->format('Y-m-d'))->first())
                {
                    $day["holy_day"][] = $currentDate->format('Y-m-d');
                }
                else
                {
                    $day["on_day"][] = $currentDate->format('Y-m-d');
                }
            }
            $currentDate->modify('+1 day');
        }
        return $day;
    }
    static public function alot_leave($selected,$payload)
    {
        $users = users::where(["status"=>1,"role"=>1])->get();
        foreach($users as $user)
        {
            $leave = new Leave_balance();
            $leave->emp_id = $user->id;
            $leave->txn_type = 1;
            $leave->leave_type = $selected["type"];
            $leave->credit = $selected["leave_credit"];
            $leave->start_date = $selected["date_range"]["start"];
            $leave->end_date = $selected["date_range"]["end"];
            $leave->leave_day = 0;
            $leave->approved_by = 0;
            $leave->status = 1;
             $leave->remark = "system alot leave";
            $leave->save();
        }
        $log = new leave_alot_log();
        $log->txn_type = 1;
        $log->date = $payload["date"];
        $log->leave_type = $selected["type"];
        $log->credit = $selected["leave_credit"];
        $log->save();
    }
    static public function get_monthly_leave($user_id,$payroll)
    {
        $start_date = date("Y-m-d",strtotime($payroll->start_date));
        $end_date = date("Y-m-t",strtotime($payroll->end_date));
        $paid_count = 0;
        $unpaid_count = 0;
        $days = [];
        $leaves = Leave_balance::whereBetween('start_date', [$start_date, $end_date])->where("status",1)->get();
        foreach($leaves as $leave)
        {
            $day_log = json_decode($leave->day_log,true);
            $leave_count = 0;
            if($leave->end_date > $end_date)
            {
                foreach($day_log["on_day"] as $row)
                {
                    if($row <= $end_date)
                    {
                        $days[] = ["date"=>$row,"type"=>$leave->leave_type];
                        $leave_count = $leave_count+1;
                    }
                }
            }
            else
            {
                foreach($day_log["on_day"] as $row)
                {
                    $days[] = ["date"=>$row,"type"=>$leave->leave_type];
                }
                $leave_count = $leave->leave_day;
            }
            if($leave->leave_type==0)
            {
                $unpaid_count = $unpaid_count + $leave_count;
            }
            else
            {
                $paid_count = $paid_count + $leave_count;
            }
        }
        return ["paid"=>$paid_count,"unpaid"=>$unpaid_count,"log"=>$days];
    }
}
