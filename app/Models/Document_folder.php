<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document_folder extends Model
{
    protected $table="document_folder";

    static public function get_folder($user_id)
    {
        $res = Document_folder::where("emp_id",$user_id)->get();
        if(count($res)>3)
        {
            return $res;
        }
        else
        {
            $exist_folder_code = [1=>false,2=>false,3=>false,4=>false];
            foreach($res as $folder)
            {
                if($folder->folder_code!=0)
                {
                    $exist_folder_code[$folder->folder_code] = true; 
                }
            }
            foreach($exist_folder_code as $key=>$value)
            {
                if($value==false)
                    {
                    $folder = new Document_folder();
                    $folder->emp_id = $user_id;
                    $folder->folder_code = $key;
                    switch($key)
                    {
                        case 1:
                            $folder->folder_name = "Personal";
                            $folder->folder_description = "Basic Documents, Bank Details, Identity Details";
                        break;
                        case 2:
                            $folder->folder_name = "Education";
                            $folder->folder_description = "All education Docs";
                        break;
                        case 3:
                            $folder->folder_name = "Office";
                            $folder->folder_description = "Increment Latter, Migration Latter, Offer Latter";
                        break;
                        case 4:
                            $folder->folder_name = "Salary Slip";
                            $folder->folder_description = "Salary Slip";
                        break;
                    }
                    $folder->save();
                }
            }
            $res = Document_folder::where("emp_id",$user_id)->get();
            return $res;
        }
    }
}
