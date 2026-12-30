<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@if (session('success')) 
<p> {{session('success')}} </p> 
@endif



<form method="GET" action="{{route('tasks.index')}}">
    @csrf
    <input type="text" name="search" id="search">
<button type="submit" >Search</button>
</form>
<table>
<tr><th>S/N</th><th>Title</th><th>Description</th><th>Status</th><th>Operations</th></tr>
<?php
$count=1;
?>
@foreach($tasks as $task)

<tr><td>{{$count}}</td><td>{{$task->title}}</td><td>{{$task->description}}</td><td>{{$task->status}}</td><td><a href="{{route('tasks.show',$task->id)}}">View Task</a> | <a href="{{route('tasks.edit',$task->id)}}">Edit Task</a></td>
<td> |           
    <form method="POST" action="{{route('tasks.destroy',$task->id)}}"  onsubmit="return confirm('Are you sure you want to delete this task?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="delete-link">Delete</button>
    </form>
</td>
</tr>
<?php
$count++;
?>

@endforeach
</table>

