<!DOCTYPE html>
<html>
<head>
    <title>Lista de Usuarios</title>
</head>
<body>
    <h1>Usuarios</h1>
    <ul Style="list-style-type: none; padding: 0;">
        @foreach($users as $user)
            <li Style="            background: #fff;
            margin: 8px 0;
            padding: 12px 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            font-size: 16px;
            color: #444;
            transition: 0.3s;">{{ $user->Nombres }} - {{ $user->Correo }}</li>
        @endforeach
    </ul>
</body>
</html>
