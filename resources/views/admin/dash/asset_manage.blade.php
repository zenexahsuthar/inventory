@extends('admin.dash.layout')
@section("content")
<div class="p-6">
  <div class="contain text-lg font-semibold my-4">Categories</div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    @foreach($category as $cat)
    <a href="{{route('asset_view',$cat->id)}}" class="bg-gray-100 rounded-lf shadow p-4 flex items-center space-x-4">
      <div class="p-2 bg-teal-100 text-teal-600 rounded-full">
       <i class="fa fa-user-plus" aria-hidden="true"></i>
      </div>
      <div>
        <div class="text-xl font-bold">{{$cat->name}}</div>
        <div class="text-sm text-gray-500"></div>
       </div>
      </a>
    @endforeach
  </div>
</div>
@endsection("content")