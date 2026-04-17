<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h2>edit user</h2>
  <form action="{{ route('student.update', $student->id) }}" method="post">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $student->name }}" placeholder="Name">
    <input type="text" name="course" value="{{ $student->course }}" placeholder="Course">

    <button type="submit">Submit</button>
  </form>


  <h2>Add user </h2>
  <form action="{{ route('student.store') }}" method="post">
    @csrf
    <input type="text" name="name" placeholder="Name">
    <input type="text" name="course" placeholder="Course">
    <button type="submit">Submit</button>

  

@if($errors -> any())
@foreach($errors -> all() as $error)
<p style="color: red">{{ $error }}</p> 
@endforeach
@endif

</body>
</html>



// create  a  view with with name  - register.blade.php with post method, action - /register name, email, passord, phone no button ,    



