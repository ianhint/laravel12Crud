<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$title}}</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 2rem;
            color: #222;
            background: #f7f7f7;
            font: 16px/1.5 system-ui, sans-serif;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 1.5rem;
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
        }

        h1 {
            margin: 1.25rem 0;
            font-size: 1.5rem;
        }

        .button {
            display: inline-block;
            padding: 0.5rem 0.75rem;
            color: #fff;
            background: #2563eb;
            border-radius: 4px;
            text-decoration: none;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-table th,
        .student-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #e5e5e5;
            text-align: left;
        }

        .student-table th {
            background: #f3f4f6;
        }

        @media (max-width: 600px) {
            body {
                padding: 1rem;
            }

            .container {
                padding: 1rem;
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- <a href="/students/create">New Student</a> or --}}
            <a href="{{route('students.create')}}" class="button">New Student</a>

        {{-- <a href="/students/create" class="button">New Student</a>  --}}

        {{-- {{$students}} --}}
        <h1>Student List</h1>

        <table class="student-table" border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Gender</th>
                <th>Action</th>
                
            </tr>
            @foreach ($students as $student)
            
            <tr>
                <td>{{$student->id}}</td>
                <td>{{$student->name}}</td>
                <td>{{$student->email}}</td>
                <td>{{$student->gender}}</td>
                <td >
                    
                    <a href="{{route('students.edit',$student->id)}}">Edit</a> 

                   <form method="post" action="{{route('students.delete',$student->id)}}">
                    {{-- <form method="post" action="/students/{{$student->id}}"> --}}
                        @csrf
                        {{-- @method('DELETE') --}}
                    <button type="submit"> Delete </button>
                    </form> 
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>