<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body {
            max-width: 480px;
            margin: 40px auto;
            padding: 24px;
            color: #222;
            background: #f5f5f5;
            font: 16px/1.5 system-ui, sans-serif;
        }

        form {
            padding: 20px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        input[type="text"] {
            width: 100%;
            margin-top: 6px;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        input[type="submit"] {
            padding: 9px 16px;
            color: white;
            background: #2563eb;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>Edit Student</h1>
   

    <form action="{{route('students.update',$data['id'])}}" method="post">
        @csrf
        Name: <input type="text" name="name" value="{{$data['name']}}"> <br><br>
        Email: <input type="text" name="email"  value="{{$data['email']}}"><br><br>
        Gender : <input type="radio" name="gender" value="male" {{($data['gender']=="male")? 'checked': ""}}>Male
        <input type="radio" name="gender" value="female" {{($data['gender']=="female")? 'checked': ""}} >Female <br><br>
        <input type="submit" name="submit" value="Update">
    </form>
    
</body>
</html>