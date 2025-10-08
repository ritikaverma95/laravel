<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <h1> All students </h1>
  <a href = "{{route('homepage')}}"> back to home </a>
  <table border="1" cellpadding ="10" cellspacing ="0">
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th> Email</th>
      <th>Details </th>
</tr>
@foreach($students as $student)
<tr>
  <td> {{$student->id}}</td>
  <td>{{$student->name}}</td>
  <td>{{$student->email}}</td>
  <td> <a href ="{{url('/student/'.$student->id)}}">View </a> </td>
</tr>
@endforeach
</table>

</body>
</html>