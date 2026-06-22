<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>EquityX</title>
</head>
<body>
    <form action="{{route('email_verification',['id' => $user->id])}}" class="form" method="POST">
        @csrf
        <input type="hidden" name="activation_token" value="{{$token}}">
    </form>
    <script>
        const form = document.querySelector('.form');
        window.onload = () => {
            form.submit();
        }
    </script>
</body>
</html>