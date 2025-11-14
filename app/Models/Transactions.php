<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    static public function create_txn($txn_type,$desk_id,$asset_id,$emp_id,$ticket)
    {
        $txn = new Transactions();
        $txn->txn_type = $txn_type;
        $txn->desk_id = $desk_id;
        $txn->asset_id = $asset_id;
        $txn->emp_id = $emp_id;
        $txn->ticket_no = $ticket;
        $txn->created_by = USER_ID;
        $txn->txn_datetime = date("Y-m-d H:i:s");
        $txn->save();
    }
    static public function get_txn_type()
    {
        return [
            "1"=>"Assign Asset",
            "2"=>"Un-Assign Asset",
            "3"=>"Assign Desk",
            "4"=>"Un-Assign Desk",
            "5"=>"In Backup Asset",
            "6"=>"In Use Assets",
            "7"=>"Allot Asset to Employee",
        ];
    }
}