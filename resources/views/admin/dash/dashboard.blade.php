@extends('admin.dash.layout')
@section("content")
<div class="p-6 bg-gray-100">
  <div class="contain text-lg font-semibold my-4">Desks</div>
  <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <!-- Total Agents -->
    <div class="bg-white rounded-lf shadow p-4 flex items-center space-x-4">
      <div class="p-2 bg-teal-100 text-teal-600 rounded-full">
       <i class="fa fa-user-plus" aria-hidden="true"></i>
      </div>
      <div>
        <div class="text-xl font-bold">{{$desk_stat["assigned"]}}</div>
        <div class="text-sm text-gray-500">Assigned desk</div>
       </div>
    </div>

    <!-- Total Admins -->
    <div class="bg-white rounded-lf shadow p-4 flex items-center space-x-4">
      <div class="p-2 bg-blue-100 text-sky-600 rounded-full">
        <i class="fas fa-user-times"></i>
      </div>
      <div>
        <div class="text-xl font-bold">{{$desk_stat["backup"]}}</div>
        <div class="text-sm text-gray-500">Unassign desk</div>
       </div>
    </div>

    <!-- Withdrawal Amounts -->
    <div class="bg-white rounded-lf shadow p-4 flex items-center space-x-4">
      <div class="p-2 bg-gray-100 text-gray-600 rounded-full">
        <i class="fa-solid fa-gear"></i>
      </div>
      <div> 
        <div class="text-xl font-bold">{{$desk_stat["maintenance"]}}</div>
        <div class="text-sm text-gray-500">Under Maintenance</div>
        
      </div>
    </div>

    <!-- Total Transactions -->
    <div class="bg-white rounded-lf shadow p-4 flex items-center space-x-4">
      <div class="p-2 bg-fuchsia-100 text-fuchsia-600 rounded-full">
        <i class="fas fa-desktop" aria-hidden="true"></i>
      </div>
      <div>
        <div class="text-xl font-bold">{{$desk_stat["all"]}}</div>
        <div class="text-sm text-gray-500">All desk</div>
        </div>
    </div>
  </div>
  <div class="contain text-lg font-semibold my-4">Assests</div>
  <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <!-- Total Agents -->
    <div class="bg-white rounded-lf shadow p-4 flex items-center space-x-4">
      <div class="p-2 bg-teal-100 text-teal-600 rounded-full">
       <i class="fa fa-user-plus" aria-hidden="true"></i>
      </div>
      <div>
        <div class="text-xl font-bold">{{$asset_stat["assigned"]}}</div>
        <div class="text-sm text-gray-500">Assigned Assets</div>
       </div>
    </div>

    <!-- Total Admins -->
    <div class="bg-white rounded-lf shadow p-4 flex items-center space-x-4">
      <div class="p-2 bg-blue-100 text-sky-600 rounded-full">
        <i class="fas fa-user-times"></i>
      </div>
      <div>
        <div class="text-xl font-bold">{{$asset_stat["backup"]}}</div>
        <div class="text-sm text-gray-500">Backup Assets</div>
       </div>
    </div>

    <!-- Withdrawal Amounts -->
    <div class="bg-white rounded-lf shadow p-4 flex items-center space-x-4">
      <div class="p-2 bg-gray-100 text-gray-600 rounded-full">
        <i class="fa-solid fa-gear"></i>
      </div>
      <div> 
        <div class="text-xl font-bold">{{$asset_stat["maintenance"]}}</div>
        <div class="text-sm text-gray-500">Under Maintenance</div>
        
      </div>
    </div>

    <!-- Total Transactions -->
    <div class="bg-white rounded-lf shadow p-4 flex items-center space-x-4">
      <div class="p-2 bg-fuchsia-100 text-fuchsia-600 rounded-full">
        <i class="fas fa-desktop" aria-hidden="true"></i>
      </div>
      <div>
        <div class="text-xl font-bold">{{$asset_stat["all"]}}</div>
        <div class="text-sm text-gray-500">All Assets</div>
        </div>
    </div>
  </div>
    
  {{-- <div class="text-lg text-black font-semibold px-8 pt-8"></div>
  <div class="bg-white  px-1 w-full ">
        <table class="w-full text-left p-4 rounded-mf overflow-hidden ">
          <thead class="bg-gray-300  ">
            <tr>
              <th class="p-3">Ticket_no</th>
              <th class="p-3">Create-by</th>
              <th class="p-3">Issue_type</th>
              <th class="p-3">Desk_name</th>
              <th class="p-3">Assest_name</th>
              
              <th class="p-3">Action</th>
            </tr>
          </thead>
          <tbody>
           
            <tr class="border-t">
              <td class="p-4 flex items-center gap-3 ">
                
                <div>
                  <div class="font-semibold">zns_12</div>
                  
                </div>
              </td>
              <td class="p-4">ght</td>
              <td class="p-4">Hardware</td>
              <td class="p-4">123</td>
              <td class="p-4">1234</td>
               
                <td class="p-4"><button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded-lf">Mange </button></td>
                 
            </tr>

             <tr class="border-t bg-gray-100">
              <td class="p-4 flex items-center gap-3">
                
                <div>
                  <div class="font-semibold">zns_88</div>
                  
                </div>
              </td>
              <td class="p-4">gh</td>
              <td class="p-4">Hardware</td>
              <td class="p-4">072</td>
              <td class="p-4">4389</td>
               
                <td class="p-4"><button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded-mf">Mange </button></td> 
            </tr>
            
            <tr class="border-t">
              <td class="p-4 flex items-center gap-3">
                
                <div>
                  <div class="font-semibold ">zns_88</div>
                  
                </div>
              </td>
              <td class="p-4">gh</td>
              <td class="p-4">Hardware</td>
              <td class="p-4">072</td>
              <td class="p-4">4389</td>
               
                <td class="p-4"><button class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded-mf">Mange </button></td> 
            </tr>
            
          </tbody>
         </table>
  </div> --}}
</div>
@endsection("content")