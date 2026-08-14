<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tenants</title>
    <style>
        body{font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial; background:#f7fbff;margin:0;color:#0f172a}
        .wrap{max-width:1100px;margin:40px auto;padding:20px}
        .card{background:#fff;border-radius:12px;box-shadow:0 8px 24px rgba(15,23,42,0.06);padding:18px}
        h1{margin:0 0 12px 0}
        .list{display:grid;gap:12px}
        .item{display:flex;justify-content:space-between;align-items:center;padding:12px;border-radius:10px;border:1px solid #eef4ff;background:linear-gradient(180deg,#ffffff,#fbfdff)}
        .meta{display:flex;gap:12px;align-items:center}
        .id{background:#eef2ff;color:#1e3a8a;padding:6px 10px;border-radius:999px;font-weight:700}
        .domain{color:#2563eb;font-weight:600}
        a.open{background:#2563eb;color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none;font-weight:700}
        .muted{color:#6b7280}
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <h1>Tenants</h1>
            <p class="muted">Listing of tenants in the central application. Click a domain to open tenant site.</p>

            @if($tenants->isEmpty())
                <div style="margin-top:16px">No tenants found.</div>
            @else
                <div class="list" style="margin-top:16px">
                    @foreach($tenants as $t)
                        <div class="item">
                            <div class="meta">
                                <div class="id">{{ $t->id }}</div>
                                <div>
                                    <div style="font-weight:700">{{ $t->name ?? 'Unnamed Tenant' }}</div>
                                    <div class="muted">{{ $t->created_at ?? '' }}</div>
                                </div>
                            </div>

                            <div style="display:flex;gap:12px;align-items:center">
                                @if(isset($t->domains) && count($t->domains))
                                    @php $first = $t->domains[0]->domain ?? $t->domains[0] ?? null; @endphp
                                    <a class="open" href="/tenants/{{ $t->id }}">Details</a>
                                    <div style="margin-left:8px" class="domain">{{ $first }}</div>
                                @else
                                    <div class="muted">No domain</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</body>
</html>
