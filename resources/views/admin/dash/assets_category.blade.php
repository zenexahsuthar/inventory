@extends('admin.dash.layout')
@section("content")
<div class="p-4">
    <div class="w-full grid grid-cols-1 px-4 pt-6 xl:grid-cols-3 xl:gap-4 dark:bg-gray-900">
      <div class="mb-4 col-span-full xl:mb-2">
          @include('inventory.admin.dash.asset_header')
      </div>
  </div>
    <div class="p-6">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="text-xl font-semibold">Assets</h2>
          <p class="text-sm text-gray-500">Manage Assets</p>
          @if (session('success'))
              <div class="text-green-600 font-semibold">
                  {{ session('success') }}
              </div>
          @endif
        </div>
        <div class="flex space-x-2">
          <button class="px-4 py-2 border border-2 border-gray-300 font-semibold rounded-lf">Export</button>
          <a href="{{route('add_asset')}}" class="px-4 py-2 bg-gray-900 text-white font-semibold rounded-lf">Add Asset</a>
        </div>
      </div>
      <!-- Filters -->
      <div class="w-full">
        <form action="" id="filter" method="GET" class="flex items-center space-x-3 mb-4">
          <select name="type" onchange="sort_type()" id="category" class="px-3 py-2 border rounded-lf">
            <option value>Select Category</option>
            @foreach($category as $asset)
            @if($asset->is_root==1)
              <option value="{{$asset->id}}">{{$asset->name}}</option>
            @endif
            @endforeach()
          </select>
           <select name="type" onchange="sort_type()" id="types" class="px-3 w-40 py-2 border rounded-lf">
          </select>
          <select id="statusFilter" onchange="filter_asset()" name="status" class="px-3 py-2 border rounded-lf">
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
              <th class="px-4 py-3">Name</th>
              <th class="px-4 py-3">Assign with Desk</th>
              <th class="px-4 py-3">Type</th>
              <th class="px-4 py-3">Brand</th>
              <th class="px-4 py-3">Warranty</th>
              <th class="px-4 py-3">Expire Date</th>
              <th class="px-4 py-3 text-center">Status</th>
              <th class="px-4 py-3 text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @if(count($assets) > 0)
            @foreach($assets as $row)
            <tr class="text-center hover:bg-gray-200">
              <td class="px-4 py-3 text-left">{{$row->asset_name}}</td>
              <td class="px-4 py-3 text-left">{{$row->desk_name==null?'-':$row->desk_name}}</td>
              <td class="px-4 py-3 text-left">{{$row->category_name}}</td>
              <td class="px-4 py-3 text-left">{{$brand[$row->asset_brand]}}</td>
              @if($row->is_warranty==1)
                @if($row->warranty_expire_on > date("Y-m-d"))
                <td class="px-4 py-3 text-left">
                  <span class="py-1 px-3 rounded-mf text-xs font-semibold bg-green-600 text-gray-100">Under Warranty</span>
                </td>
                @else
                <td class="px-4 py-3 text-left">
                  <span class="py-1 px-3 rounded-mf text-xs font-semibold bg-red-600 text-gray-100">Warranty Expired</span>
                </td>
                @endif
                <td class="px-4 py-3 text-left">{{$row->warranty_expire_on}}</td>
              @else
                <td class="px-4 py-3 text-left">
                  <span class="py-1 px-3 rounded-mf text-xs font-semibold bg-gray-300 text-gray-500">Not Applied</span>
                </td>
                <td class="px-4 py-3 text-center">{{$row->warranty_expire_on==null?'-':$row->warranty_expire_on}}</td>
              @endIf
              <td class="px-4 py-3">
                @if($row->status=="1")
                <span class="py-1 px-3 rounded-mf text-xs font-semibold bg-green-600 text-gray-100">In Use</span>
                @elseif($row->status=="0")
                <span class="py-1 px-3 rounded-mf text-xs font-semibold bg-gray-300 text-gray-800">In Backup</span>
                @elseif($row->status=="2")
                <span class="py-1 px-3  rounded-mf text-xs font-semibold bg-yellow-600 text-gray-100">Under Maintence</span>
                @elseif($row->status=="3")
                <span class="py-1 px-3  rounded-mf text-xs font-semibold bg-red-600 text-gray-100">Scarped</span>
                @endif
                </td>
              <td class="px-4 flex py-3">
                <div class="ml-auto">
                  <a href="{{route('manage_asset',$row->asset_name)}}" title="Manage Desk">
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
              <td colspan="8" class="px-4 py-3 text-center">Asset Not Found</td>
            </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
</div>
<script>
    var types = @json($type);
    function sort_type()
    {
      var category = document.getElementById("category").value;
      var brandSelect = document.getElementById("types");
      brandSelect.innerHTML = "";
      let options = document.createElement("option");
      options.text = "Select Type"
      options.value = ""
      brandSelect.appendChild(options);
        for(var i=0;i<types.length;i++)
        {
          if(types[i].root_id==parseInt(category))
          {
            var option = document.createElement("option");
            option.value = types[i].id;
            option.text = types[i].name;
            brandSelect.appendChild(option);
          }
          var option = document.createElement("option");
          option.value = brands[i];
          option.text = brands[i];
          brandSelect.appendChild(option);
        }
    }
  function filter_asset()
  {
    var filter = document.getElementById("filter");
    filter.submit();
  }
</script>
@endsection("content")