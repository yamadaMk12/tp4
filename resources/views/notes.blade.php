<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des notes</title>
    <style>
        .vert { background-color: green; }
        .orange { background-color: orange; }
        .rouge { background-color: red; }
        table { border-collapse: collapse; width: 50%; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
    </style>
</head>
<body>

<h2>Recherche d’un élève</h2>

<form action="{{ route('search') }}" method="POST">
    @csrf
    <input type="text" name="txtRech" value="{{ old('txtRech') }}" placeholder="Entrez un nom">
    <button type="submit">Rechercher</button>
</form>

<br>

<table>
    <tr>
        <th>Nom</th>
        <th>Note</th>
    </tr>

    @forelse($notes as $name => $note)
        @php
            if ($note > 10) $class = "vert";
            elseif ($note >= 8) $class = "orange";
            else $class = "rouge";
        @endphp
        <tr>
            <td class="{{ $class }}">{{ $name }}</td>
            <td class="{{ $class }}">{{ $note }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="2">Cet élève ne figure pas dans le tableau</td>
        </tr>
    @endforelse
</table>

</body>
</html>