Tenant API (Request-based)

Overview
- The request-based tenant API lets clients identify a tenant using the `X-Tenant` header or `?tenant=` query parameter. The endpoint initializes tenancy for the request using the existing Stancl Tenancy resolver and returns tenant metadata.

File
- The implementation is in `routes/tenant.php`. See the docs file at [docs/tenant-api.md](docs/tenant-api.md).

Endpoints
- `POST /api/tenant/info` : Returns tenant information for the tenant identifier provided in the request.

Headers & Query Parameters
- Header: `X-Tenant: <tenant-id>` — preferred for API clients.
- Query parameter: `?tenant=<tenant-id>` — alternative for simple requests.

Response (success)
- Status: `200 OK`
- JSON body example:

```
{
  "id": "<tenant-id>",
  "name": "Tenant Name",
  "data": { "plan": "starter" }
}
```

Response (not found)
- Status: `404 Not Found`
- JSON body example:

```
{ "error": "Tenant not found" }
```

Errors & Notes
- If you call from a central domain and `PreventAccessFromCentralDomains` middleware is applied, the request will be aborted. The current API route omits that middleware so `127.0.0.1`/`localhost` can be used for local testing.
- The resolver expects a tenant identifier that can be used by `tenancy()->find($id)` — by default the tenant `id`.

Examples
- Header example:

```bash
curl -X POST 'http://127.0.0.1:8000/api/tenant/info' \
  -H 'X-Tenant: 00000000-0000-4000-8000-000000000000' \
  -H 'Accept: application/json'
```

- Query example:

```bash
curl -X POST 'http://127.0.0.1:8000/api/tenant/info?tenant=00000000-0000-4000-8000-000000000000' \
  -H 'Accept: application/json'
```

JavaScript (fetch) example

```javascript
fetch('/api/tenant/info', {
  method: 'POST',
  headers: {
    'X-Tenant': '00000000-0000-4000-8000-000000000000',
    'Accept': 'application/json'
  }
}).then(r => r.json()).then(console.log)
```

Security & Production Recommendations
- Protect the endpoint with authentication (API keys, OAuth, or token-based auth) before exposing publicly.
- Apply rate limiting and logging for abuse detection.
- Consider allowing domain names as identifiers by implementing a resolver that looks up tenants by domain or by accepting domain strings and mapping them to tenant IDs.

Next steps
- Add additional request-based endpoints (create tenant, list tenant domains, tenant-specific actions).
- Add feature tests to `tests/Feature` verifying header and query resolution.
