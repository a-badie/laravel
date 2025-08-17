<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>users data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
  <style>
    body {
      background: #f9fafb;
      font-family: 'Cairo', sans-serif;
      padding: 30px;
      min-height: 100vh;
    }
    .container {
      max-width: 1500px;
      margin: auto;
      background: #fff;
      padding: 25px 30px;
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #1e293b;
      font-weight: 700;
    }
    table th, table td {
      text-align: center;
      vertical-align: middle;
      font-size: 1rem;
    }
    .summary-table {
      width: 100%;
      margin-top: 25px;
    }
    .summary-table th, .summary-table td {
      text-align: center;
      padding: 12px;
      border: 1px solid #e2e8f0;
      background-color: #f8fafc;
      font-weight: 600;
      color: #334155;
    }
    .empty-msg {
      text-align: center;
      color: #64748b;
      margin-top: 40px;
      font-size: 1.2rem;
      font-weight: 600;
    }
    .back-btn {
      display: block;
      margin: 30px auto 0;
      padding: 10px 30px;
      background-color: #64748b;
      color: #fff;
      border: none;
      border-radius: 10px;
      font-size: 1rem;
      text-align: center;
      text-decoration: none !important;
      width: fit-content;
    }
    .back-btn:hover {
      background-color: #475569;
    }
    .delivered {
      background-color: #e0f7fa !important;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>users data</h2>
    <table class="table">
                <thead>
                    <tr>
                    <th scope="col">id</th>
                    <th scope="col">name</th>
                    <th scope="col">email</th>
                    <th scope="col">passwrod</th>
                    <th scope="col">action</th>
                    </tr>
                </thead>
                @foreach ($arrayOfData as $show)
                    <tbody>
                        <tr>
                        <th scope="row">{{$show->id}}</th>
                        <td>{{$show->name}}</td>
                        <td>{{$show->email}}</td>
                        <td>{{$show->password}}</td>
                        <td>
                            <a href="{{route('register.edit',$show->id)}}"  class="btn btn-danger">edit</a>
                        <form action="{{ route('register.destroy', $show->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-info">Delete</button>
                        </form>
                        </td>
                        </tr>
                    </tbody>
                @endforeach
    </table>
</body>
</html>
