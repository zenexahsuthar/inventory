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
    <form action="" method="POST">
      @csrf
    <div class="p-6">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="text-xl font-semibold flex">{{$desk_id}}</h2>
           <div class="w-64 p-2">
            <input name="ticket" required class="py-2 w-full px-2" placeholder="Enter Ticket Number">
          </div>
        </div>
        <div class="flex space-x-2">
          <a onclick="add_row()" class="cursor-pointer px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">+ Add</a>
        </div>
      </div>
        <div class="bg-white shadow rounded-lf overflow-hidden">
          <table class="w-full text-left">
            <thead class="bg-gray-600 text-white font-semibold">
             <tr>
                <th class="px-4 py-3">Asset Type</th>
                <th class="px-4 py-3">Asset</th>
                <th class="px-4 py-3 text-right">Action</th>
              </tr>
            </thead>
            <tbody id="asset_group" class="divide-y divide-gray-100">
            </tbody>
          </table>
        </div>
        <div class="py-4">
          <div class="flex items-center justify-between mb-4">
            <div class="flex ml-auto space-x-2">
              <button type="submit" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">save</button>
            </div>
          </div>
        </div>
      </form>
</div>

<script>

  var assets = @json($assets);
  var assets_arr = JSON.parse(assets.replace('\u0022','"'));
  var i = 0;
  function remove_row(id)
  {
    
    var asset_group = document.getElementById("asset_group");
    var asset = document.getElementById("asset_"+id);
    asset_group.removeChild(asset);
  }
  function add_row()
  {
    debugger;
    var asset_group = document.getElementById("asset_group");
    console.log(asset_group);
    i = i+1;
    var tr = document.createElement("tr");
    // tr.id = "asset_"+i;
    // // td for type
    // var td = document.createElement("td");
    // td.className = "p-2";
    // var select = document.createElement("select");
    // select.id = "select_"+i;
    // select.className = "py-2";
    // select.setAttribute("name","type[]");
    // select.setAttribute("onchange","select_type("+i+")");
    // @foreach($type as $types)
    // var option = document.createElement("option");
    // option.className = "p-2";
    // option.setAttribute("value","{{$types->id}}");
    // option.innerHTML = "{{$types->name}}";
    // select.appendChild(option);
    // @endforeach();
    // td.appendChild(select);
    // tr.appendChild(td);
    // // td for asset
    // var td = document.createElement("td");
    // td.className = "p-2";
    // var select = document.createElement("select");
    // select.id = "asset_select_"+i;
    // select.className = "py-2";
    // select.setAttribute("name","assets[]");
    // select.setAttribute("onchange","asset_select_("+i+")");
    // var option = document.createElement("option");
    // option.className = "p-2";
    // option.innerHTML = "=====Select Device Type======";
    // select.appendChild(option);
    // td.appendChild(select);

    // var td = document.createElement("td");
    // td.className = "p-2";
    // td.innerHTML = `<span onclick="remove_row(${i})">
    //       <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 ml-auto cursor-pointer">
    //         <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
    //       </svg>
    //     </span>`;

    // // final append
    // tr.appendChild(td);
    var html=`
    <td class="p-2 w-42">
      <select onchange="select_type(${i})" id="type_select_${i}" name="type[]" class="py-2 w-42" id="">
        <option>=====Select Device Type======</option>`;
        @foreach($type as $typ)
        html += `<option value="{{$typ->id}}">{{$typ->name}}</option>`;
           @endforeach(); 
       html +=`</select>
      </td>
      <td class="p-2 w-42">
        <select id="asset_select_${i}" name="assets[]" class="py-2 w-42" id="">
          <option>=====Select Device Type======</option>
         
        </select>
      </td>
      <td class="p-2">
        <span onclick="remove_row(${i})">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 ml-auto cursor-pointer">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
          </svg>
        </span>
      </td>`;
    tr.innerHTML = html;
    asset_group.appendChild(tr);
  }

function select_type(id)
  {
    var type = document.getElementById("type_select_"+id);
    var asset = document.getElementById("asset_select_"+id);
    var filter = assets_arr.filter(res => res.asset_type === type.value);
    var html = "<option value>Select Asset</option>";
    for(var i = 0; filter.length  > i;i++)
    {
      let res = filter[i];
      html= html+`<option value="${res.asset_name}">${res.asset_name}</option>`;
    }
    console.log(html);
    asset.innerHTML =html;
  }
</script>
@endsection("content")