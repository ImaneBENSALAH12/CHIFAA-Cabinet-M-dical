@extends('app')

@section('title','Médecins')

@section('content')

<h1>Liste des Médecins</h1>

<table>
    <tr>
        <th>Nom</th>
        <th>Spécialité</th>
    </tr>

    @foreach($medecins as $medecin)
    <tr>
        <td>{{ $medecin->nom }}</td>
        <td>{{ $medecin->specialite }}</td>
    </tr>
    @endforeach

</table>

@endsection