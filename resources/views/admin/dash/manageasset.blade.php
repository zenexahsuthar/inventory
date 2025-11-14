@extends('admin.dash.layout')
@section("content")
<div class="p-4">
    <div class="w-full">
      <span class="text-sm font-medium text-gray-400">Dashboard</span>
      /
      <span class="text-sm font-medium text-gray-600">Asset</span>
      /
      <span class="text-sm font-medium text-gray-600">Manage</span>
    </div>
    @if($assets)
    <div class="p-6">
      <div class="flex items-center justify-between mb-4">
        <div class="text-gray-600">
          <h2 class="text-xl font-semibold flex">{{$assets['info']->asset_name}}</h2>
          @if($assets["info"]->status==1)
          <h5 class="text-sm font-normal flex"><div class="h-3 m-1.5 rounded-full ml-1 w-3 rounded-xs bg-green-600" title="Un Assgined"></div><div class="py-1 text-xs font-semibold text-green-600">In Use</div></h5>
          @elseif($assets['info']->status==0)
          <h5 class="text-sm font-normal flex"><div class="h-3 m-1.5 rounded-full ml-1 w-3 rounded-xs bg-gray-600" title="Un Assgined"></div><div class="py-1 text-gray-600 text-xs font-semibold">In Backup</div></h5>
          @endif
          @if($assets["info"]->is_warranty==1 && $assets['info']->warranty_expire_on > date("Y-m-d"))
          <h5 class="text-sm font-normal flex"><div class="h-3 m-1.5 rounded-full ml-1 w-3 rounded-xs bg-green-600" title="Un Assgined"></div><div class="py-1 text-xs font-semibold text-green-600">Under Warranty | Expire on : {{$assets['info']->warranty_expire_on}}</div></h5>
          @else
          <h5 class="text-sm font-normal flex"><div class="h-3 m-1.5 rounded-full ml-1 w-3 rounded-xs bg-red-600" title="Un Assgined"></div><div class="py-1 text-xs text-red-600 font-semibold">Warranty Expire</div></h5>
          @endif
          <p class="text-xs py-1 font-medium text-gray-800">Refrence Number : {{$assets['info']->ref_no!=""?$assets['info']->ref_no:'NA'}} | Serial Number : {{$assets['info']->serial_no!=""?$assets['info']->serial_no:'NA'}} | Model Number : {{$assets['info']->model}} | Purchase Date : {{$assets['info']->purchase_date!=""?$assets['info']->purchase_date:'NA'}} | Ownership Type : {{$assets['info']->ownership}} | Amount : ₹ {{$assets['info']->purchase_amt!="0"?number_format($assets['info']->purchase_amt,2):'NA'}}</p>
          <p class="text-xs py-1 font-medium text-gray-500"><span class="text-gray-900">Remarks</span> : {{$assets['info']->remarks!=""?$assets['info']->remarks:'NA'}}</p>
        </div>
        <div class="flex">
          <a onclick="openModal()" class="px-4 mr-2 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">Edit Configuration</a>
          @if($category->type==0)
          <a onclick="openeditModal()" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">Update Status</a>
          @elseif($category->type==2 && $assets['info']->status==0)
          <a onclick="openeditModal()" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-sm text-white font-semibold rounded-lf">Allot To Employee</a>
          @endif
        </div>
      </div>
      <div class="w-full flex flex-wrap">
        <div class="w-full pl-2">
          <div class="w-full py-4 font-semibold">
            History
          </div>
          <div class="bg-white shadow rounded-lf overflow-hidden">
            <table class="w-full text-left">
              <thead class="bg-gray-600 text-white font-semibold">
               <tr>
                 <th class="px-4 py-3">Date</th>
                  <th class="px-4 py-3">Name</th>
                  <th class="px-4 py-3">Txn Type</th>
                  <th class="px-4 py-3 text-right">Ticket Number</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                @if(count($assets["history"])==0)
                  <tr>
                    <td colspan="4" class="text-center py-2">No History Found</td>
                  </tr>
                @else
                  @foreach($assets["history"] as $asset)
                  <tr class="text-center hover:bg-gray-200">
                    <td class="px-4 py-3 text-left">{{$asset->txn_datetime}}</td>
                  <td class="px-4 py-3 text-left">{{$asset->asset_name}}</td>
                  <td class="px-4 py-3 text-left font-semibold">{{$txn[$asset->txn_type]}}</td>
                  <td class="px-4 py-3 text-right">{{$asset->ticket_no}}</td> 
                </tr>
                  @endforeach()
                  @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div id="folderModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
          <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✕</button>
          <h2 class="text-xl font-bold text-gray-800 mb-4">Edit Configuration</h2>
          <div>
            <form action="" class="flex flex-wrap" method="post">
              @csrf
              <div class="w-1/2 px-1">
                <label class="text-sm" for="">Refrence / Invoice Number</label>
                <input type="text" name="ref_no" value="{{$assets['info']->ref_no}}"  placeholder="Ref No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
              </div>
              <div class="w-1/2 px-1">
                <label class="text-sm" for="">Serial Number</label>
                <input type="text" name="serial_no" value="{{$assets['info']->serial_no}}"  placeholder="Serial No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
              </div>
              <div class="w-1/2 px-1">
                <label class="text-sm" for="">Model Number</label>
                <input type="text" name="model" value="{{$assets['info']->model}}"  placeholder="Model No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
              </div>
              <div class="w-1/2 px-1">
                <label class="text-sm" for="">Purchase Date</label>
                <input type="date" name="purchase_date" value="{{$assets['info']->purchase_date}}"  placeholder="Ref/Sr No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
              </div>
              <div class="w-1/2 px-1">
                <label class="text-sm" for="">Purchase Amount</label>
                <input type="number" step="1" min="0.00" name="purchase_amt" value="{{$assets['info']->purchase_amt}}"  placeholder="Ref/Sr No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">  
              </div>
              <div class="w-1/2 px-1">
                <label class="text-sm" for="">Under Warranty</label>
                <select type="number" name="warranty" placeholder="Ref/Sr No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
                  <option @if($assets['info']->is_warranty==1) selected @endif value="1">Yes</option>
                  <option @if($assets['info']->is_warranty==0) selected @endif  value="0">No</option>
                </select>  
              </div>
               <div class="w-1/2 px-1">
                <label class="text-sm" for="">Ownership</label>
                <select type="number" name="ownership" placeholder="Ref/Sr No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
                  <option @if($assets['info']->ownership=='Rental') selected @endif value="Rental">Rental</option>
                  <option @if($assets['info']->ownership=='Company Owned') selected @endif value="Company Owned">Company Owned</option>
                </select>
              </div>
              <div class="w-1/2 px-1">
                <label class="text-sm" for="">Warranty Expire</label>
                <input type="date" name="warranty_expire" value="{{$assets['info']->warranty_expire_on}}"  placeholder="Ref/Sr No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
              </div>
              <div class="w-full px-1">
                <label class="text-sm" for="">Remarks</label>
                <textarea placeholder="Remarks" class="p-2 w-full rounded-mf border border-l" name="remarks" id="" rows="4">{{$assets['info']->remarks}}</textarea>
              </div>
              <div class="flex justify-end  ml-auto space-x-3">
                <button onclick="closeModal()" type="button" class="px-4 py-2 border rounded-lf text-gray-100 font-semibold bg-gray-600 hover:bg-gray-700">Cancel</button>
                <button type="submit"
                        class="px-4 py-2 font-semibold bg-yellow-400 text-white rounded-lf hover:bg-yellow-500">
                  Update Asset 
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div id="editModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
          <button onclick="closeeditModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✕</button>
          <h2 class="text-xl font-bold text-gray-800 mb-4">Change Status</h2>
          <div>
            <form action="" class="flex flex-wrap" method="post">
              @csrf
              @if($category->type==0)
              <div class="w-1/2 px-1">
                <input type="hidden" name="change_status" value="true">
                <label class="text-sm" for="">Ticket Number</label>
                <input type="text" name="ticket" placeholder="Ticket No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
              </div>
              <div class="w-1/2 px-1">
                <label class="text-sm" for="">Status</label>
                <select name="status" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
                  @if($assets["info"]->status==1) 
                  <option value="0">In Backup</option>
                  @else
                  <option  value="1">In Used</option>
                  @endif
                </select>  
              </div>
              <div class="flex justify-start ml-auto space-x-3">
                <button onclick="closeeditModal()" class="px-4 py-2 border rounded-lf text-gray-100 font-semibold bg-gray-600 hover:bg-gray-700">Cancel</button>
                <button type="submit"
                        class="px-4 py-2 font-semibold bg-yellow-400 text-white rounded-lf hover:bg-yellow-500">
                  Update Status 
                </button>
              </div>
              @elseif($category->type==2)
            <div class="w-1/2 px-1">
                <input type="hidden" name="assign_asset" value="true">
                <label class="text-sm" for="">Ticket Number</label>
                <input type="text" name="ticket" placeholder="Ticket No" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
              </div>
              <div class="w-1/2 px-1">
                <label class="text-sm" for="">Assign To</label>
                <select name="emp_id" required class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-1 focus:ring-gray-500">
                  <option value>Select Employee</option>
                  @foreach($employees as $emp)
                  <option value="{{$emp->id}}">{{$emp->first_name." ".$emp->last_name}} : {{$emp->employee_id}}</option>
                  @endforeach()
                </select>  
              </div>
              <div class="flex justify-start ml-auto space-x-3">
                <button onclick="closeeditModal()" class="px-4 py-2 border rounded-lf text-gray-100 font-semibold bg-gray-600 hover:bg-gray-700">Cancel</button>
                <button type="submit"
                        class="px-4 py-2 font-semibold bg-yellow-400 text-white rounded-lf hover:bg-yellow-500">
                  Allot Asset 
                </button>
              </div>
              @endif
              
            </form>
          </div>
        </div>
      </div>
    </div>
    @endif()
</div>
<script>
  function openModal() {
    document.getElementById('folderModal').classList.remove('hidden');
  }
  function closeModal() {
    document.getElementById('folderModal').classList.add('hidden');
  }
  function openeditModal(json){
    var arr = 
    document.getElementById('editModal').classList.remove('hidden');
  }
  function closeeditModal() {
    document.getElementById('editModal').classList.add('hidden');
  }
  </script>
@endsection("content")