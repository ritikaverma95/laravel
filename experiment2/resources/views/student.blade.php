<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h2> Student Details </h2>
  <p> <strong>Name:</strong> {{$student->name}}</p>
  <p> <strong>Email:</strong> {{$student->email}}</p>

  <a href="{{ route('student.record')}}">Back to All Students </a><br>
  <a href="{{route('homepage')}}"> Back to home </a>
  
</body>
</html>
