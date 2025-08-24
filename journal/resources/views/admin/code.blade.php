<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accès Admin</title>
</head>
<body>
    <h1>Entrez le code d'accès</h1>
    <form method="POST" action="{{ route('admin.dashboard') }}">
        @csrf
        <input type="password" name="admin_code" placeholder="Code secret">
        <button type="submit">Accéder</button>
    </form>
</body>
</html>
