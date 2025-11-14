@extends('admin.dash.layout')
@section("content")
<div class="p-4">
    <div class="w-full">
      <span class="text-sm font-medium text-gray-400">Dashboard</span>
      /
      <span class="text-sm font-medium text-gray-600">Desk</span>
    </div>
    <div class="p-6">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="text-xl font-semibold">Desks</h2>
          <p class="text-sm text-gray-500">Manage Desk</p>
        </div>
        <div class="flex space-x-2">
          <button class="px-4 py-2 border border-2 border-gray-300 font-semibold rounded-lf">Export</button>
          <a href="{{route('add_desk')}}" class="px-4 py-2 bg-gray-900 text-white font-semibold rounded-lf">Add Desks</a>
        </div>
      </div>

      <!-- Filters -->
      <div class="w-full">
        <form action="" id="filter" method="GET" class="flex items-center space-x-3 mb-4">
          <select name="department" onchange="filter_desk()" class="px-3 py-2 border rounded-lf">
            @foreach($departs as $depart=>$key)
            <option @if($depart==$get['department']) selected @endif value="{{$depart}}">{{$key}}</option>
            @endforeach
          </select>
          <select id="statusFilter" onchange="filter_desk()" name="status" class="px-3 py-2 border rounded-lf">
            @foreach($status as $stat=>$key)
            <option @if($stat==$get['status']) selected @endif value="{{$stat}}">{{$key}}</option>
            @endforeach
          </select>
           <button  type="submit" class="px-4 py-2 bg-gray-900 text-white font-semibold rounded-lf">Filter</button>
        </form>
      </div>

      <!-- Employee Table -->
      <div class="bg-white shadow rounded-lf overflow-hidden">
        <table class="w-full text-left">
          <thead class="bg-gray-600 text-white font-semibold">
            <tr>
              <th class="px-4 py-3">Desk Name</th>
              <th class="px-4 py-3">Desk Number</th>
              <th class="px-4 py-3">Desk Department</th>
              <th class="px-4 py-3 text-center">Status</th>
              <th class="px-4 py-3 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @if(count($desks) > 0)
            @foreach($desks as $row)
            <tr class="text-center hover:bg-gray-200">
              <td class="px-4 py-3 text-left">{{$row["desk_name"]}}</td>
              <td class="px-4 py-3 text-left">{{$row["desk_number"]}}</td>
              <td class="px-4 py-3 text-left">{{$row["desk_department"]}}</td>
              <td class="px-4 py-3">
                @if($row["status"]=="1")
                <span class="py-1 px-3 rounded-mf text-xs font-semibold bg-green-600 text-gray-100">Assigned</span>
                @elseif($row["status"]=="0")
                <span class="py-1 px-3 rounded-mf text-xs font-semibold bg-gray-300 text-gray-800">Not Assign</span>
                @elseif($row["status"]=="2")
                <span class="py-1 px-3 rounded-mf text-xs font-semibold text-gray-600">Under Maintence</span>
                @endif
                </td>
              <td class="px-4 flex py-3">
                <div class="ml-auto">
                  <a href="{{route('manage_desk',$row['desk_name'])}}" title="Manage Desk">
                   <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                  </svg>
                  </a>
                </div>
              </td>
            </tr>
            @endforeach()
            @else
            <tr class="text-center hover:bg-gray-200">
              <td colspan="6" class="px-4 py-3 text-center">Desk Not Found</td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
</div>
<script>

  function filter_desk()
  {
    var filter = document.getElementById("filter");
    filter.submit();
  }
</script>
@endsection("content")