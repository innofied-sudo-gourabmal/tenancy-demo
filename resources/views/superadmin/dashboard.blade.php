<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <div class="max-w-6xl mx-auto py-8 px-4">
        <div class="flex items-center justify-between mb-8">
            <div>
                <p class="text-sm uppercase tracking-wide text-indigo-600 font-semibold">Tenant Control</p>
                <h1 class="text-3xl font-bold">Super Admin Panel</h1>
            </div>
            <form method="POST" action="{{ route('superadmin.logout') }}">
                @csrf
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg hover:bg-slate-700">Logout</button>
            </form>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 p-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Create Tenant</h2>
                <form method="POST" action="{{ route('superadmin.tenants.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium mb-2">Tenant Name</label>
                        <input id="name" name="name" type="text" required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
                    </div>
                    <div class="mb-4">
                        <label for="domain" class="block text-sm font-medium mb-2">Domain</label>
                        <input id="domain" name="domain" type="text" required class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="acme.localhost" />
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700">Save Tenant</button>
                </form>
            </div>

            <div class="lg:col-span-2 bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Tenant List</h2>

                @if ($tenants->isEmpty())
                    <p class="text-slate-500">No tenants yet.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="px-3 py-2 font-semibold">Name</th>
                                    <th class="px-3 py-2 font-semibold">Domain</th>
                                    <th class="px-3 py-2 font-semibold">Status</th>
                                    <th class="px-3 py-2 font-semibold">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tenants as $tenant)
                                    <tr class="border-t border-slate-200">
                                        <td class="px-3 py-3">{{ $tenant->name ?? 'Unnamed Tenant' }}</td>
                                        <td class="px-3 py-3">{{ $tenant->domains->first()->domain ?? '—' }}</td>
                                        <td class="px-3 py-3">
                                            <span class="inline-flex px-2 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-medium">Active</span>
                                        </td>
                                        <td class="px-3 py-3">
                                            @php $domain = $tenant->domains->first()->domain ?? null; @endphp
                                            @if($domain)
                                                <a href="http://{{ $domain }}:8000/tenant" target="_blank" rel="noopener noreferrer" class="inline-block bg-indigo-600 text-white px-3 py-1 rounded-md hover:bg-indigo-700">View</a>
                                            @else
                                                <span class="text-sm text-slate-500">No domain</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
