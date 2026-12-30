<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>cPanel Database Migrations | Zorviga</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #042b21;
            color: #f4f6f8;
            min-height: 100vh;
            padding: 40px 20px;
        }
        .wrap { max-width: 820px; margin: 0 auto; }
        .card {
            background: #ffffff;
            color: #212b36;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.32);
            margin-bottom: 24px;
        }
        .head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
            padding-bottom: 18px;
            border-bottom: 1px solid #dfe3e8;
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
        }
        .pill-ok { background: #e6f6ec; color: #00a544; }
        .pill-err { background: #fef2f2; color: #e40014; }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 24px;
        }
        .meta-box {
            background: #f4f6f8;
            border: 1px solid #dfe3e8;
            border-radius: 12px;
            padding: 14px 16px;
        }
        .meta-box span { display: block; font-size: 12px; color: #637381; font-weight: 600; }
        .meta-box strong { font-size: 15px; color: #063d2f; }
        label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; }
        input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid #dfe3e8;
            font-family: inherit;
            font-size: 14px;
            margin-bottom: 16px;
        }
        .btn-row { display: flex; flex-wrap: wrap; gap: 12px; }
        .btn {
            padding: 11px 20px;
            border-radius: 10px;
            border: none;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-primary { background: #063d2f; color: #fff; }
        .btn-primary:hover { background: #0a5240; }
        .btn-gold { background: #fbd819; color: #042b21; }
        .btn-outline { background: #fff; border: 1px solid #dfe3e8; color: #212b36; }
        .console {
            background: #0b1915;
            color: #9ee872;
            font-family: Consolas, monospace;
            font-size: 13px;
            padding: 16px;
            border-radius: 12px;
            white-space: pre-wrap;
            margin-top: 18px;
        }
        .alert-err {
            background: #fef2f2;
            border: 1px solid #ffcaca;
            color: #e40014;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 13.5px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #eef1f4; }
        th { color: #637381; font-size: 12px; text-transform: uppercase; }
        @media (max-width: 640px) { .meta-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <div class="head">
                <div>
                    <h1 style="font-size:22px; color:#063d2f;">Zorviga cPanel Migration Runner</h1>
                    <p style="font-size:13.5px; color:#637381;">Run Laravel database migrations, seeders, and storage links on shared hosting without SSH.</p>
                </div>
                <span class="pill {{ $dbConnected ? 'pill-ok' : 'pill-err' }}">
                    {{ $dbConnected ? 'Database Connected' : 'Connection Failed' }}
                </span>
            </div>

            <div class="meta-grid">
                <div class="meta-box">
                    <span>Driver</span>
                    <strong>{{ strtoupper($dbConnection) }}</strong>
                </div>
                <div class="meta-box">
                    <span>Database Name</span>
                    <strong>{{ $dbName }}</strong>
                </div>
                <div class="meta-box">
                    <span>Applied Migrations</span>
                    <strong>{{ $appliedMigrations->count() }}</strong>
                </div>
            </div>

            @if ($dbError)
                <div class="alert-err"><strong>DB Error:</strong> {{ $dbError }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('cpanel.migrations.run') }}">
                @csrf
                <label for="access_key">cPanel Migration Access Key (<code>MIGRATION_ACCESS_KEY</code> in <code>.env</code>)</label>
                <input type="password" id="access_key" name="access_key" placeholder="Enter MIGRATION_ACCESS_KEY" required>

                <div class="btn-row">
                    <button type="submit" name="action" value="migrate" class="btn btn-primary">Run Migrations</button>
                    <button type="submit" name="action" value="seed" class="btn btn-gold">Run Database Seeder</button>
                    <button type="submit" name="action" value="storage_link" class="btn btn-outline">Create Storage Link</button>
                    <a href="{{ route('home') }}" class="btn btn-outline" style="text-decoration:none; margin-left:auto;">&larr; Website</a>
                </div>
            </form>

            @if (session('migration_output'))
                <div class="console">{{ session('migration_output') }}</div>
            @endif
        </div>

        <div class="card">
            <h2 style="font-size:17px; margin-bottom:14px;">Applied Migrations History</h2>
            @if ($appliedMigrations->isEmpty())
                <p style="font-size:13.5px; color:#637381;">No migrations recorded yet. Click <strong>Run Migrations</strong> above to initialize the schema.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Migration</th>
                            <th>Batch</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($appliedMigrations as $mig)
                            <tr>
                                <td>{{ $mig->id }}</td>
                                <td><code>{{ $mig->migration }}</code></td>
                                <td>{{ $mig->batch }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>
