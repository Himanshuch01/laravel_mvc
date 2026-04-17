<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h2>Edit user </h2> 

  <form action="{{ route('student.update', $student->id) }}" method="post">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $student->name }}" placeholder="Name">
    <input type="text" name="course" value="{{ $student->course }}" placeholder="Course">

    <button type="submit">Submit</button>
  </form>
  @if($errors -> any())
  @foreach($errors -> all() as $error)
  <p style="color: red">{{ $error }}</p>  
  @endforeach
  @endif 

  
</body>
</html>
