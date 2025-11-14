@extends('admin.dash.layout')
@section("content")
<div class="p-4">
    <div class="w-full">
      <span class="text-sm font-medium text-gray-400">Dashboard</span>
      /
      <span class="text-sm font-medium text-gray-600">Desk</span>
      /
      <span class="text-sm font-medium text-gray-600">Manage</span>
    </div>
    @if($desk)
    <div class="p-6">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="text-xl font-semibold flex">{{$desk["info"]->desk_name}}</h2>
          @if($desk["info"]->status==1)
          <h5 class="text-sm font-normal flex"><div class="h-4 m-1.5 rounded-full ml-0 w-4 rounded-xs bg-green-600" title="Un Assgined"></div><div class="py-1 font-semibold text-green-600">Assigned</div></h5>
          @elseif($desk["info"]->status==0)
          <h5 class="text-sm font-normal flex"><div class="h-4 m-1.5 rounded-full ml-0 w-4 rounded-xs bg-gray-800" title="Un Assgined"></div><div class="py-1 text-gray-800 font-semibold">Un-Assigned</div></h5>
          @endif
        </div>
        <div class="flex space-x-2">
          @if($desk["info"]->status==1)
          <a href="{{route('assign_assets',$desk_id)}}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">Assign Assets</a>
          <a href="{{route('unassign_assets',$desk_id)}}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">Un Assign Assets</a>
           <a href="{{route('unassign_desk',$desk_id)}}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">Un-Assign Desk</a>
           @endif
          @if($desk["info"]->status==0)
           <a href="{{route('assign_desk',$desk_id)}}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">Assign Desk</a>
           @endif
          <!-- <a href="{{route('relocate_desk',$desk_id)}}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">Relocate Desk</a> -->
        </div>
      </div>
      <div class="w-full flex flex-wrap">
        <div class="w-2/5 pr-2">
          <div class="w-full py-4 font-semibold">
            Assigned Assets
          </div>
          <div class="bg-white shadow rounded-lf overflow-hidden">
            <table class="w-full text-left">
              <thead class="bg-gray-600 text-white font-semibold">
               <tr>
                  <th class="px-4 py-3">Name</th>
                  <th class="px-4 py-3">Type</th>
                  <th class="px-4 py-3">Brand</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                @if(count($desk["assets"])!=0)
                  @foreach($desk["assets"] as $assets)
                  <tr class="hover:bg-gray-200">
                    <td class="px-4 py-3 text-left">{{$assets["asset_name"]}}</td>
                    <td class="px-4 py-3 text-center">{{$assets["category_name"]}}</td>
                    <td class="px-4 py-3 text-right">{{$assets["brand_name"]}}</td>
                </tr>
                  @endforeach()
                  @else
                  <tr class="text-center hover:bg-gray-200">
                    <td colspan="3" class="px-4 py-3 text-center">Asset Not Assigned</td>
                  </tr>
                  @endif
              </tbody>
            </table>
          </div>
        </div>
        <div class="w-3/5 pl-2">
          <div class="w-full py-4 font-semibold">
            History
          </div>
          <div class="bg-white shadow rounded-lf overflow-hidden">
            <table class="w-full text-left">
              <thead class="bg-gray-600 text-white font-semibold">
               <tr>
                 <th class="px-4 py-3">Date</th>
                  <th class="px-4 py-3">Name</th>
                  <th class="px-4 py-3 text-right">Txn Type</th>
                  <th class="px-4 py-3 text-right">Ticket Number</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                  @foreach($desk["history"] as $asset)
                  <tr class="text-center hover:bg-gray-200">
                  <td class="px-4 py-3 text-left">{{$asset->txn_datetime}}</td>
                  @if($asset->txn_type==3 || $asset->txn_type==4)
                  <td class="px-4 py-3 text-left">{{$asset->first_name}} {{$asset->last_name}}</td>
                  @else
                  <td class="px-4 py-3 text-left">{{$asset->asset_name}}</td>
                  @endif
                  <td class="px-4 py-3 text-right">{{$txn[$asset->txn_type]}}</td>
                  <td class="px-4 py-3">{{$asset->ticket_no}}</td> 
                </tr>
                  @endforeach()
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
    @endif()
</div>
@endsection("content")