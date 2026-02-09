<!-- declare new attribute -->
@props(['active'=>false])
<a {{$attributes}} 
aria-current="{{$active?'page':'false'}}"
class="{{$active?'bg-gray-900 text-white':'text-gray-300'}}
 rounded-md px-3 py-2 text-sm font-medium text-gray-300 hover:bg-white/5 hover:text-white">{{$slot}}
</a>
