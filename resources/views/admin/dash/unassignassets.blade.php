@extends('admin.dash.layout')
@section("content")

<style>
  
   .form-container {
      background-color: #fff;
      margin: 40px auto;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 80%;
      max-width: 900px;
    }

    .form-container h2 {
      margin-bottom: 25px;
      font-size: 22px;
    }
    .form-group {
      margin-bottom: 20px;
      flex: 1;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-size: 16px;
      font-weight: 500;
    }

    input, select {
      width: 100%;
      padding: 14px;
      border: 1px solid #ccc;
      background-color: #f0f0f0;
      border-radius: 8px;
      font-size: 16px;
      transition: border 0.3s ease;
    }

    input:focus, select:focus {
      outline: none;
      border: 1px solid #2563eb;
      background-color: #fff;
    }

    .form-row {
      display: flex;
      gap: 25px;
    }

    .btn {
      background-color: #2563eb;
      color: #fff;
      border: none;
      padding: 14px 28px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      font-size: 16px;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: #1e40af;
    }
</style>
<div class="p-4">
    <div class="w-full">
      <span class="text-sm font-medium text-gray-400">Dashboard</span>
      /
      <span class="text-sm font-medium text-gray-600">Desk</span>
      /
      <span class="text-sm font-medium text-gray-600">Manage</span>
    </div>
   
    <div class="p-6">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="text-xl font-semibold flex">{{$desk->desk_name}}</h2>
        </div>
      </div>
      <form action="" method="POST">
        @csrf
        <div class="w-full">
          <div class="form-row">
            <div class="form-group">
               <label for="department">Change Status</label>
               <select name="status" required id="department">
                   <option value="0">Move In Backup</option>
                   <option value="2">Move In maintenance</option>
                   <option value="3">Movw In Damaged</option>
               </select>
             </div>
            <div class="form-group">
              <label for="start">Ticket Number</label>
              <input type="text" required  name="ticket" placeholder="Ticket Number">
            </div>
          </div>
        </div>
        <div class="bg-white shadow rounded-lf overflow-hidden">
          <table class="w-full text-left">
            <thead class="bg-gray-600 text-white font-semibold">
             <tr>
                <th class="px-4 w-16 py-3">Select</th>
                <th class="px-4 py-3">Asset Type</th>
                <th class="px-4 py-3">Asset</th>
                <th class="px-4 py-3 text-right">Action</th>
              </tr>
            </thead>
            <tbody id="asset_group" class="divide-y divide-gray-100">
              @if(count($assets) > 0)
              @foreach($assets as $asset)
              <tr>
                <td><input type="checkbox" name="asset[]" value="{{$asset->id}}"></td>
                <td class="px-4 py-3 text-left">{{$asset["asset_name"]}}</td>
                <td class="px-4 py-3 text-left">{{$asset["category_name"]}}</td>
                <td class="px-4 py-3 text-right">{{$asset["brand_name"]}}</td>
              </tr>
              @endforeach
             @else
              <tr>
                <td colspan="4" class="text-center py-2">No Asset Assigned</td>
              </tr>
             @endif
            </tbody>
          </table>
        </div>
        <div class="py-4">
          <div class="flex items-center justify-between mb-4">
            <div class="flex ml-auto space-x-2">
              <button type="submit" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">Un-assign</button>
            </div>
          </div>
        </div>
      </form>
</div>

<script>

  var assets = "{{$assets}}";
  var assets_arr = JSON.parse(assets.replace(/&quot;/g,'"'));
  var i = 0;
  var asset_group = document.getElementById("asset_group");
  function remove_row(id)
  {

    var asset = document.getElementById("asset_"+id);
    asset_group.removeChild(asset);
  }
 

function select_type(id)
  {
    debugger;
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