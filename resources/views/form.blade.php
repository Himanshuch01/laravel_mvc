<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration form</title>
</head>
<body>
  <h1>Student Registration Form</h1>
  @if($errors->any())
  <div style="color:red; border:1px solid red; padding:10px">
    <ul>
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif 
  <form method="post" action="/submit-form">
    @csrf
    <lable for="username">Enter Username</lable>
    <input type="text" name="username" placeholder="Enter Username" required />
    @error('username')
    <span style="color:red">{{ $message }}</span>
    @enderror
    <br/>
    <lable for="name">Enter name </lable>
    <input type="text" name="name" placeholder="Enter name" required />
    @error('name')
    <span style="color:red">{{ $message }}</span>
    @enderror
    <br/>
    <label for="password">Enter Password</label>
    <input type="password" name="password" placeholder="Enter Password" required />
    @error('password')
    <span style="color:red">{{ $message }}</span>
    @enderror
    <br/>
    <label for="email">Enter Email</label>
    <input type="email" name="email" placeholder="Enter Email" required />
    @error('email')
    <span style="color:red">{{ $message }}</span>
    @enderror
    <br/>
    <button type="submit">Submit</button>
    
  </form>
</body>
</html>