@extends('admin.dash.layout')
@section("content")
<div class="grid grid-cols-1 px-4 pt-6 xl:grid-cols-3 xl:gap-4 dark:bg-gray-900">
    <div class="mb-4 col-span-full xl:mb-2">
        <span class="text-sm font-medium text-gray-400">Dashboard</span>
        /
        <span class="text-sm font-medium text-gray-600">Category</span>
    </div>
</div>
<div class="w-full px-6 pt-6">
        @if(session('success'))
            <div class="text-green-600 text-sm">
                {{ session('success')}}
            </div>
        @endif
</div>
<div class="w-full">
      @if(session('error'))
          <div class="text-red-600 text-sm">
              {{session('error')}}
          </div>
      @endif
</div>
<div class="w-full px-4">
    <div class="w-full">
        <div class="w-full flex flex-wrap mb-6">
            <h2 class="flex text-2xl font-bold text-sky-600">Category</h2>
            <button onclick="openModal()" class="flex ml-auto py-1 px-4 rounded-mf bg-sky-600 text-white font-semibold">Add Category</button>
        </div>
        <div class="overflow-x-auto bg-white shadow rounded-xl">
    <table class="min-w-full text-sm text-left text-gray-600">
      <thead class="text-gray-700 bg-gray-300 text-xs uppercase tracking-wide">
        <tr>
          <th class="px-6 py-3">Name</th>
          <th class="px-6 py-3">Type</th>
          <th class="px-6 py-3">Code</th>
          <th class="px-6 py-3">Parent</th>
          <th class="px-6 py-3 text-right">Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($data as $field)
        <tr class="border-b hover:bg-gray-50">
          <td class="px-6 py-4">{{$field->name}}</td>
          <td class="px-6 py-4">
            @if($field->type==0)
            None Assignable
            @elseif($field->type==1)
            Assignable
            @else
            One Time
            @endif
          </td>
          <td class="px-6 py-4">
            {{$field->label}}
          </td>
          <td class="px-6 py-4">
            @if($field->is_root==1)
            Root
            @else
            {{$field->parent_name}}
            @endif
          <td class="px-6 py-4 flex text-right text-gray-800 cursor-pointer">
            <a href="{{route('remove_category',$field->id)}}" class="px-2 ml-auto" title="Remove">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                </svg>
            </a>
          </td>
        </tr>
        @endforeach()
      </tbody>
    </table>
  </div>
    </div>
</div>
<div id="folderModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
    <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✕</button>
    <h2 class="text-xl font-bold text-gray-800 mb-4">Add Category</h2>
    <div>
      <form action="" method="post">
        @csrf
        <input type="text" name="name" required placeholder="Enter Category name" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
        <input type="text" name="label"  placeholder="Enter Category label" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
        <select name="type" required class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
          <option value="0">None Assignable</option>
          <option value="1">Assignable</option>
          <option value="2">One Time</option>
        </select>
        <select name="root_id" required class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
          <option value="0">Root</option>
          @foreach($data as $field)
          @if($field->is_root==1)
          <option value="{{$field->id}}">{{$field->name}}</option>
          @endif
          @endforeach()
        </select>
        <div class="flex justify-end space-x-3">
          <button onclick="closeModal()" class="px-4 py-2 border rounded-lf text-gray-600 hover:bg-gray-100">Cancel</button>
          <button type="submit" 
                  class="px-4 py-2 bg-green-600 text-white rounded-lf hover:bg-green-700">
            Create Feild
          </button>
        </div>

      </form>
    </div>
  </div>
</div>
<div id="editModal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center z-50">
  <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 relative">
    <button onclick="closeeditModal()" class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">✕</button>
    <h2 class="text-xl font-bold text-gray-800 mb-4">Add New Field</h2>
    <div>
      <form action="" method="post">
        @csrf
        <input type="text" name="field_name" required placeholder="Enter Field name" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
        <select name="field_type" required placeholder="Enter Field name" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
            <option value="1">Earning</option>
            <option value="0">Deduction</option>
        </select>
        <select name="value_type" required placeholder="Enter Field name" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
            <option value="1">Fixed</option>
            <option value="0">Percentage</option>
        </select>
        <input type="number" name="value" required placeholder="Enter Value" class="w-full border rounded-lf px-3 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-green-500">
        <div class="flex justify-end space-x-3">
          <button onclick="closeeditModal()" class="px-4 py-2 border rounded-lf text-gray-600 hover:bg-gray-100">Cancel</button>
          <button type="submit" 
                  class="px-4 py-2 bg-green-600 text-white rounded-lf hover:bg-green-700">
            Create Feild
          </button>
        </div>

      </form>
    </div>
  </div>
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