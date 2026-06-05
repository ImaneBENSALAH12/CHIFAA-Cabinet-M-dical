<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Consultations | CHIFAA Médecin</title>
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
    .badge { display: inline-block; padding: 6px 10px; border-radius: 999px; font-size: 12px; }
    .badge-confirmed { background: #dcfce7; color: #166534; }
    .badge-pending { background: #fef3c7; color: #92400e; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Consultations</h1>
      <a href="{{ route('medecin.dashboard') }}" class="btn">Retour au tableau</a>
    </div>
    <div class="card">
      @if($consultations->isEmpty())
        <div class="empty">Aucune consultation trouvée.</div>
      @else
        <table>
          <thead>
            <tr>
              <th>Patient</th>
              <th>Date</th>
              <th>Heure</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            @foreach($consultations as $consultation)
              <tr>
                <td>{{ $consultation->patient->nom ?? 'Patient' }} {{ $consultation->patient->prenom ?? '' }}</td>
                <td>{{ optional($consultation->date)->format('d/m/Y') ?? 'N/A' }}</td>
                <td>{{ $consultation->heure ?? 'N/A' }}</td>
                <td>
                  @if(strtolower($consultation->statut ?? '') === 'confirmé' || strtolower($consultation->statut ?? '') === 'confirme')
                    <span class="badge badge-confirmed">Confirmé</span>
                  @else
                    <span class="badge badge-pending">En attente</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      @endif
    </div>
  </div>
</body>
</html>
