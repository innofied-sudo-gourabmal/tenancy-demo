<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tenant Details</title>
    <style>
        :root{
            --bg:#f6f9fc;
            --card:#ffffff;
            --muted:#6b7280;
            --accent:#3b82f6;
            --radius:12px;
            --shadow: 0 6px 18px rgba(15,23,42,0.08);
        }
        *{box-sizing:border-box}
        body{font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background:var(--bg); margin:0; color:#0f172a}
        .wrap{max-width:1100px;margin:40px auto;padding:20px}
        .header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
        .title{font-size:1.25rem;font-weight:600}
        .subtitle{color:var(--muted);font-size:0.95rem}

        .grid{display:grid;grid-template-columns:1fr 360px;gap:20px}
        @media (max-width:880px){.grid{grid-template-columns:1fr}}

        .card{background:var(--card);border-radius:var(--radius);box-shadow:var(--shadow);padding:20px}
        .meta{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:12px}
        .badge{background:#eef2ff;color:var(--accent);padding:6px 10px;border-radius:999px;font-weight:600;font-size:0.85rem}
        .row{display:flex;justify-content:space-between;align-items:center;margin:8px 0}
        .label{color:var(--muted);font-size:0.9rem}
        .value{font-weight:600}

        pre.json{background:#0b1220;color:#e6f0ff;padding:12px;border-radius:8px;overflow:auto;font-size:0.85rem}

        ul.domains{list-style:none;padding:0;margin:0;display:flex;gap:8px;flex-wrap:wrap}
        ul.domains li{background:#fff5f0;border-radius:999px;padding:6px 10px;color:#7c2d12;font-weight:600}

    </style>
</head>
<body>
    <div class="wrap">
        <div class="header">
            <div>
                <div class="title">Tenant Details</div>
                <div class="subtitle">Overview for your current tenant.</div>
            </div>
            <div class="meta">
                <div class="badge">ID: {{ $tenant->id ?? 'N/A' }}</div>
                <div class="badge">{{ $tenant->name ?? 'Unnamed' }}</div>
            </div>
        </div>

        <div class="grid">
            <div class="card">
                <div style="margin-bottom:10px;font-weight:700;color:#0f172a">Details</div>
                <div class="row"><div class="label">Name</div><div class="value">{{ $tenant->name ?? 'N/A' }}</div></div>
                <div class="row"><div class="label">Created</div><div class="value">{{ $tenant->created_at ?? 'N/A' }}</div></div>
                <div class="row"><div class="label">Updated</div><div class="value">{{ $tenant->updated_at ?? 'N/A' }}</div></div>

                <hr style="margin:16px 0;border:none;border-top:1px solid #eef2f6">

                <div style="margin-bottom:8px;font-weight:700;color:#0f172a">Data</div>
                @if(!empty($tenant->data))
                    <pre class="json">{{ json_encode($tenant->data, JSON_PRETTY_PRINT) }}</pre>
                @else
                    <div class="label">No extra data available.</div>
                @endif
            </div>

            <aside class="card">
                <div style="margin-bottom:10px;font-weight:700;color:#0f172a">Domains</div>
                @if(isset($tenant->domains) && count($tenant->domains))
                    <ul class="domains">
                        @foreach($tenant->domains as $domain)
                            <li>{{ $domain->domain ?? $domain }}</li>
                        @endforeach
                    </ul>
                @else
                    <div class="label">No domains registered.</div>
                @endif

                <hr style="margin:16px 0;border:none;border-top:1px solid #eef2f6">

                <div style="font-size:0.95rem;color:var(--muted)">Tip: Visit a listed domain to initialize tenant context by domain.</div>
            </aside>
        </div>
    </div>
</body>
</html>
