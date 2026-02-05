<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Admin - Leads</title>
</head>
<body>

<h1>Cadastro de Leads</h1>

<form method="POST" action="/leads">
    @csrf
    <input type="text" name="name" placeholder="Nome" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="phone" placeholder="Telefone"><br><br>
    <button type="submit">Salvar</button>
</form>

<hr>

<h2>Leads cadastrados</h2>

<ul>
@foreach($leads as $lead)
    <li>
        {{ $lead->name }} - {{ $lead->email }} - {{ $lead->phone }}
    </li>
@endforeach
</ul>

</body>
</html>
