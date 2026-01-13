<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

@auth
<p>congrats you are logged in </p>
<form action="/logout" method="POST">
@csrf
<button type="submit" >Log out</button>
</form>

@else
    <div style='border:2px solid black; width:300px; height:300px; text-align:center;'>
        <h1>Welcome to Home Page</h1>
        <form action="/register" method="POST">
          @csrf
            <input type="text" name="name" placeholder="Enter your name">
            <input type="text" name="email" placeholder="Enter your email">
            <input type="password" name="password" placeholder="Enter your password">
            <br><br>
            <input type="submit" value="Submit">

        </form>

    </div>
@endauth


</body>
</html>