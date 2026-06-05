<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Statistiques | CHIFAA Médecin</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 24px; background: #f4f7fb; color: #1f2937; }
    .container { max-width: 1100px; margin: auto; }
    .header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
    .header h1 { margin: 0; font-size: 28px; }
    .btn { display: inline-block; padding: 10px 16px; background: #2563eb; color: white; border-radius: 10px; text-decoration: none; }
    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; }
    .stat-card { background: white; border-radius: 18px; padding: 24px; box-shadow: 0 12px 32px rgba(15,23,42,.08); }
    .stat-label { display: block; color: #64748b; margin-bottom: 10px; font-size: 14px; }
    .stat-value { font-size: 38px; font-weight: 700; color: #0f172a; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Statistiques</h1>
      <a href="{{ route('medecin.dashboard') }}" class="btn">Retour au tableau</a>
    </div>
    <div class="stats">
      <div class="stat-card">
        <span class="stat-label">Total patients</span>
        <span class="stat-value">{{ $stats['totalPatients'] ?? 0 }}</span>
      </div>
      <div class="stat-card">
        <span class="stat-label">Total consultations</span>
        <span class="stat-value">{{ $stats['totalConsultations'] ?? 0 }}</span>
      </div>
      <div class="stat-card">
        <span class="stat-label">Taux de satisfaction</span>
        <span class="stat-value">78%</span>
      </div>
    </div>
  </div>
</body>
</html>
