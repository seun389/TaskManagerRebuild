@if (session('success')) 
<p> {{session('success')}} </p> 
@endif

<h2>{{$task->title}}</h2> 
<p>{{$task->description}}</p> 
<p>Status:{{$task->status}}</p>
<a href="{{route('tasks.index')}}">Back to Tasks</a>