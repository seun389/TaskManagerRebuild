@if($tasks->isempty())
<p>No tasks found </p>

@else
@if (session('success')) 
<p> {{session('success')}} </p> 
@endif


<table>
<tr><th>S/N</th><th>Title</th><th>Description</th><th>Status</th></tr>
<?php
$count=1;
?>
@foreach($tasks as $task)

<tr><td>{{$count}}</td><td>{{$task->title}}</td><td>{{$task->description}}</td><td>{{$task->status}}</td></tr>
<?php
$count++;
?>

@endforeach
</table>

@endif