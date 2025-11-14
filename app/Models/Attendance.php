<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon;
use DateTime;
use App\Models\Attendance;
use session;
use Illuminate\Support\Facades\DB;

class Attendance extends Model
{
     use HasFactory, Notifiable;

     protected $fillable = [
        'user_id',
        'date',
        'day',
        'type',
        'work_start',
        'work_end',
        'lunch_start',
        'lunch_end',
        'lunch_duration',
        'work_duration',
        'break_start',
        'break_end',
        'work_status',
        'lunch_status',
        'break_status',
        'break_duration'
    ];

   static public function getTodayAttendance(){

      $attendance = Attendance::where('user_id',USER_ID)
                                ->where('date','=', Carbon::now()->format('Y-m-d'))
                                ->select('type','work_start','lunch_start','lunch_end','work_end','lunch_duration','work_duration', 'break_start','break_end','work_status','lunch_status','break_status','break_duration')->first();
      if($attendance){
         return $attendance;
      }else{
            $dateTime = new DateTime();
            $fields['date'] = $dateTime->format('Y-m-d');
            $fields['current_time'] = $dateTime->format('H:i');
            $fields['day'] = $dateTime->format('l');
            $fields['user_id'] = USER_ID;
            // $Attendance  = new Attendance();
            // $Attendance->date = $fields["date"];
            // $Attendance->day = $fields["day"];
            // $Attendance->user_id = $fields["user_id"];
            // $Attendance->work_status = 0;
            // $Attendance->lunch_status = 0;
            // $Attendance->break_status = 0;
            // $Attendance->save();
         return ["work_status"=>0,"work_status"=>0,"lunch_status"=>0,"break_status"=>0,"work_duration"=>"00:00","lunch_duration"=>"00:00","break_duration"=>"00:00"];
      }

   }
   static public function get_attendance($date,$user_id=0)
   {
      if($user_id == 0)
      {
         $attendance = DB::table('attendance')->where('attendance.date','=',$rangeStartDate)->orderBy('id', 'DESC')->select("attendance.*")->get();
      }
      else
      {
         
      }
   }
}
