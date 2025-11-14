<?php

namespace App\Models;
use App\Models\leave_balance;
use App\Models\users;
use App\Models\salary_config;
use App\Models\salary_structure;
use App\Models\payroll;

use Illuminate\Database\Eloquent\Model;

class payroll_detail extends Model
{
    static public function init($payroll)
    {
        $users = users::where(["status"=>1,"role"=>1])->get();
        foreach($users as $user)
        {
            $payroll_details = new payroll_detail();
            $payroll_details->working_day = 30;
            $payroll_details->month = $payroll->month;
            $payroll_details->emp_id = $user->id;
            $payroll_details->payroll_id = $payroll->id;
            if($user->doj < $payroll->start_date)
            {
                $payroll_details->start_date = $payroll->start_date;
                $payroll_details->end_date = $payroll->end_date;
            }
            else
            {
                $start_date = date("d",strtotime($user->doj));
                $payroll_details->start_date = date("Y-m-d",strtotime($user->doj));
                $payroll_details->working_day = (30 - ($start_date-1));
                $payroll_details->end_date = $payroll->end_date;
            }
            // $payroll_details->save();
            $details = payroll_detail::get_monthly_data($user,$payroll_details);
            $payroll_details->paid_day = $details["paid_day"];
            $payroll_details->unpaid_day = $details["unpaid_day"];
            $payroll_details->off_day = $details["off_day"];
            $payroll_details->status = 0;
            $payroll_details->save();
        }
        return true;
    }
    static public function get_monthly_data($user,$payroll_details)
    {
        $start_date = date("Y-m-d",strtotime($payroll_details->start_date));
        $end_date = date("Y-m-t",strtotime($payroll_details->end_date));
        $day_log = null;
        $leave = leave_balance::get_monthly_leave($user->id,$payroll_details);
        $day_log = $leave["log"];
        $attendance = attendance::whereBetween('date', [$start_date, $end_date])->where("user_id",$user->id)->sum('attend');
        $calculation_off_day = leave_balance::calaculate_off_day($start_date, $end_date);
        $holy_day = count($calculation_off_day["holy_day"]);
        $off_day = count($calculation_off_day["off_day"]);
        dd($attendance);
        $total_work_day = $payroll_details->working_day;
        $payday = $off_day+$holy_day+$attendance+$leave["paid"];
        $unpaid_day = $total_work_day - $payday;
        $pay_day = 30 - $unpaid_day;
        $res = ["paid_day"=>$pay_day,"unpaid_day"=>$unpaid_day,"off_day"=>$off_day+$holy_day];
        dd($res);
        return $res;
    }   
}