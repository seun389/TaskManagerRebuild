<form method="POST" action="{{route('tasks.update',$task->id)}}">
@csrf
@method('PUT')
<div>
<label for="title">Title</label>
<input type="text" name="title" id="title" value="{{$task->title}}" required>
<div>
</div>    
<label for="description">Description</label>
<textarea name="description" id="description">{{$task->description}}</textarea>
<div>
</div>
<label for="status" >Status</label>
<select name="status" id="status" required>
    <option value="pending" @if($task->status=="pending") selected @endif>Pending</option>
    <option value="completed" @if($task->status=="completed") selected @endif>Completed</option>
</select>
</div>
<div>
<button type="submit" name="submit">Submit</button>
</form>
</div>