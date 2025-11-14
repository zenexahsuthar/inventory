<div class="w-full rounded-mf mb-5">
    @foreach($type as $cat)
    <a href="{{route('asset_view',$cat->id)}}" class="mr-2">
        <button class="py-2 px-4 rounded-mf font-semibold @if($cat->id==$id) bg-sky-600 text-white @else bg-gray-100 text-sky-800 @endif()">{{$cat->name}}</button>
    </a>
    @endforeach
   
</div>