@extends('admin.dash.layout')
@section("content")
<div class="p-4">
    <div class="w-full">
      <span class="text-sm font-medium text-gray-400">Dashboard</span>
      /
      <span class="text-sm font-medium text-gray-600">Desk</span>
      /
      <span class="text-sm font-medium text-gray-600">Manage</span>
        /
      <span class="text-sm font-medium text-gray-600">Unassign Employee</span>
    </div>
    @if($desk)
    <div class="p-6">
      <div class="flex items-center justify-between mb-4">
        <div>
          <h2 class="text-xl font-semibold flex">{{$desk->desk_name}}</h2>
          @if($desk->status==1)
          <h5 class="text-sm font-normal flex"><div class="h-4 m-1.5 rounded-full ml-0 w-4 rounded-xs bg-green-600" title="Un Assgined"></div><div class="py-1 font-semibold text-green-600">Assigned</div></h5>
          @elseif($desk->status==0)
          <h5 class="text-sm font-normal flex"><div class="h-4 m-1.5 rounded-full ml-0 w-4 rounded-xs bg-gray-800" title="Un Assgined"></div><div class="py-1 text-gray-800 font-semibold">Un-Assigned</div></h5>
          @endif
        </div>
      </div>
      <form action="" method="post">
        <div class="w-full flex flex-wrap">
          @csrf
          <div class="w-1/2 p-2">
            <select name="emp_id" required class="py-2 w-full px-2 border border-gray-300 text-gray-900 bg-gray-300 rounded-mf">
              <option value>Select Employee</option>
              @foreach($emp as $employee)
              <option value="{{$employee->id}}">{{$employee->first_name}} {{$employee->last_name}}</option>
              @endforeach()
            </select>
          </div>
          <div class="w-1/2 p-2">
            <input name="ticket" required class="py-2 w-full px-2 text-gray-900 bg-gray-300 rounded-mf" placeholder="Enter Ticket Number">
          </div>
          <button class="py-2 px-4 rounded-mf bg-sky-600 text-white font-semibold" type="submit">UnAssign Desk</button>
        </div>
      </form>

    </div>
    @endif()
</div>
@endsection("content")