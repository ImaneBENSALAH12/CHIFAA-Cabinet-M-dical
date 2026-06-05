@extends('app')

@section('title','Rendez-vous')

@section('content')

<h1>Liste des Rendez-vous</h1>

<table>
    <tr>
        <th>Patient</th>
        <th>Médecin</th>
        <th>Date</th>
        <th>Heure</th>
    </tr>

    @foreach($rdvs as $rdv)
    <tr>
        <td>{{ $rdv->patient->nom }}</td>
        <td>{{ $rdv->medecin->nom }}</td>
        <td>{{ $rdv->date }}</td>
        <td>{{ $rdv->heure }}</td>
    </tr>
    @endforeach

</table>

@endsection