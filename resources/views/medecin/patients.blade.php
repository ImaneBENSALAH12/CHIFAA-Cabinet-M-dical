<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Patients | CHIFAA Médecin</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 24px; background: #f4f7fb; color: #1f2937; }
    .container { max-width: 1100px; margin: auto; }
    .header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
    .header h1 { margin: 0; font-size: 28px; }
    .btn { display: inline-block; padding: 10px 16px; background: #2563eb; color: white; border-radius: 10px; text-decoration: none; }
    .card { background: white; border-radius: 18px; padding: 20px; box-shadow: 0 12px 32px rgba(15,23,42,.08); }
    table { width: 100%; border-collapse: collapse; margin-top: 18px; }
    th, td { text-align: left; padding: 14px 12px; border-bottom: 1px solid #e5e7eb; }
    th { background: #f8fafc; color: #334155; }
    tbody tr:hover { background: #f8fafc; }
    .empty { padding: 32px; text-align: center; color: #64748b; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Patients</h1>
      <a href="{{ route('medecin.dashboard') }}" class="btn">Retour au tableau</a>
    </div>
    <div class="card">
      @if($patients->isEmpty())
        <div class="empty">Aucun patient trouvé.</div>
      @else
        <table>
          <thead>
            <tr>
              <th>Nom</th>
              <th>Email</th>
              <th>Téléphone</th>
              <th>Créé le</th>
            </tr>
          </thead>
          <tbody>
            @foreach($patients as $patient)
              <tr>
                <td>{{ $patient->nom ?? 'N/A' }} {{ $patient->prenom ?? '' }}</td>
                <td>{{ $patient->email ?? 'N/A' }}</td>
                <td>{{ $patient->telephone ?? 'N/A' }}</td>
                <td>{{ optional($patient->created_at)->format('d/m/Y') ?? '-' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>
</body>
</html>
