---
title: Requests and responses
description: How to call ITFlow's API - sending your key, reading with GET, writing with JSON, what comes back, paging through lists, asking only for what you need or what changed, the client a request is for, archived records and errors.
---

## Endpoints {#endpoints}

Every endpoint is at `https://your-itflow/api/v1/`, followed by the kind of record and what to do with it:

| Action | Method | Does |
|---|---|---|
| `read.php` | GET | Lists records, or finds them |
| `create.php` | POST | Adds a record, and returns its id |
| `update.php` | POST | Changes a record |
| `archive.php`, `unarchive.php` | POST | Archives a record, or brings it back |
| `delete.php` | POST | Deletes a record for good |
| `resolve.php`, `close.php` | POST | Resolves or closes a ticket |

Not every kind of record has every action, and some have more, such as `send.php`. [Every endpoint](/api/overview#endpoints) lists them.

## Your key {#key}

Send your key in the `X-API-Key` header of every request, reads and writes alike:

```
curl https://itflow.example.com/api/v1/clients/read.php \
  -H "X-API-Key: YOUR_API_KEY"
```

In PowerShell, give `Invoke-RestMethod` the header with `-Headers @{ 'X-API-Key' = 'YOUR_API_KEY' }`. Tools such as Postman and n8n call this an API key sent in a header.

> [!WARNING]
> Don't put the key in the address, as `?api_key=` - it's turned away with a 401. Your web server writes the address of every request to its access log, and a proxy in front of it may too, so the key would end up there in plain text. Headers aren't logged. A key in a JSON body as `api_key` still works.
>
> If a key has been sent in the address, move the script to the header, then give it a new key and revoke the old one in [Admin > Users > API Keys](/admin/api-keys) - the old logs still have it. Admin > Users > API Keys flags the keys sent that way.

## Reading {#reading}

Send a GET request with the parameters in the address, and your key in the header. Encode the values for a URL. curl's `-G` with `--data-urlencode` does it for you, and in PowerShell, `[uri]::EscapeDataString()` does it:

```
curl -G https://itflow.example.com/api/v1/contacts/read.php \
  -H "X-API-Key: YOUR_API_KEY" \
  --data-urlencode "contact_email=dprescott@ravenwooddental.example"
```

With no other parameters, a read lists records. Most reads also take a record's id, such as `contact_id`, to get just that one, and some take a lookup, such as `contact_email`. Give one id or lookup at a time. If you give several, the endpoint uses the first of them in the order its reference lists them.

Many lists can be [narrowed](#filters) too, such as tickets to the open ones.

Lookups match the whole value, without regard to capitals. `contact_email=dprescott@ravenwooddental.example` finds Dana, but `contact_email=dprescott` doesn't.

## Writing {#writing}

Send a POST request with the record's fields as a JSON object in the body, and your key in the header:

```
curl -X POST https://itflow.example.com/api/v1/contacts/update.php \
  -H "X-API-Key: YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"client_id": 1, "contact_id": 2, "contact_title": "Practice Manager"}'
```

- **Updates change only what you send.** Fields you leave out keep their values.
- **Only JSON is read.** A body that isn't a JSON object - form fields, say - is read as no fields at all.
- **Dates** are `YYYY-MM-DD`, such as `2027-06-30`.
- **Yes or no** fields take `1` or `0`.
- **Ids** link records. For example, `asset_location_id` is a location's `location_id`, and `ticket_assigned_to` is an agent's `technician_id`. A field ending in `_ids`, such as `contact_location_ids`, takes several - as an array, or ids separated by commas.

## What comes back {#responses}

Every response is a JSON object:

| Field | What it is |
|---|---|
| `success` | `"True"` or `"False"` - as text, so compare it to `"True"` |
| `count` | How many records are in `data`. On an update, it's how many records changed. |
| `total` | On a [list](#paging), how many records match in all |
| `data` | The records - a list, even for one |
| `message` | What went wrong, when `success` is `"False"`. Some calls also say what they did here. |

A create returns the new record's id as `insert_id`:

```json
{ "success": "True", "count": "1", "data": [ { "insert_id": 93 } ] }
```

A record comes back with every field it has, named as ITFlow keeps them, such as `contact_name` or `asset_serial`:

- **Most values come back as text.** Numbers come back as `"145.00"`, yes-or-no fields as `"1"` or `"0"`, and anything not filled in as `null`. Convert them as you need. The few fields some endpoints work out, such as invoice tax totals, tags and role levels, are numbers.
- **Times** are `YYYY-MM-DD HH:MM:SS`, in the timezone set in [Admin > Settings](/admin/settings).
- **Tags.** A record that can be tagged comes with a `tags` list. See [Tags](/api/tags).

## Lists and paging {#paging}

A list returns 50 records unless you set `limit`, in the order they were added. To get the next page, set `offset` to the number of records already read:

| Parameter | Does |
|---|---|
| `limit` | How many records to return. 50 if you leave it out. |
| `offset` | How many to skip first. 0 if you leave it out. |
| `order` | `newest` for the last one added first. Without it, or with `oldest`, the first one added is first. |

A `limit` under 1 is read as 1, and an `offset` under 0 as 0. A few lists keep an order of their own and don't take `order`, such as calendar events, by their start. The endpoint's page says which parameters it takes.

`count` is how many are on this page, and `total` how many match in all. To know how many tickets are open, ask for one and read `total`:

```powershell
(Invoke-RestMethod -Headers $headers -Uri "$base/tickets/read.php?open=1&limit=1").total
```

Short lists, such as a ticket's tasks or your tags, have no `total`, and neither does the list of every ticket's replies. To read a whole list of any kind, keep asking for pages until one comes back with fewer than `limit`. When there is nothing left, the response is `"success": "False"`:

```powershell
$all = @(); $offset = 0; $limit = 100
do {
    $r = Invoke-RestMethod -Headers $headers -Uri "$base/assets/read.php?client_id=1&limit=$limit&offset=$offset"
    if ($r.success -ne 'True') { break }
    $all += $r.data
    $offset += $limit
} while ($r.data.Count -eq $limit)
```

## Asking for only what you need {#filters}

Some lists take parameters that narrow them. They go together, so each one you add leaves fewer records:

| To list | Ask for |
|---|---|
| Open tickets nobody has | `tickets/read.php?open=1&ticket_assigned_to=0` |
| New and Open tickets, the latest first | `tickets/read.php?ticket_status=1,2&order=newest` |
| Invoices that are late | `invoices/read.php?overdue=1` |
| Quotes waiting on an answer | `quotes/read.php?quote_status=Sent,Viewed` |
| November's payments | `payments/read.php?from=2026-11-01&to=2026-11-30` |

[Tickets](/api/tickets/read), [invoices](/api/invoices/read), [quotes](/api/quotes/read), [payments](/api/payments/read), [expenses](/api/expenses/read), [other income](/api/revenues/read), [transfers](/api/transfers/read), [trips](/api/trips/read) and [calendar events](/api/events/read) have them, and each one's page lists what it takes. A value that won't do, such as a status that doesn't exist, is turned away with a 400 that says what it takes.

> [!WARNING]
> `total`, `order`, `changed_since` and the filters on tickets, invoices, quotes, payments, expenses, other income and transfers need ITFlow 26.12.15 or later. An older one takes no notice of them, and sends the whole list.

### What changed since last time {#changed-since}

To keep another system in step with ITFlow, read everything once, then ask for what was added or changed since:

```powershell
$since = '2026-12-14T09:00:00Z'   # when the last run started

$r = Invoke-RestMethod -Headers $headers -Uri "$base/contacts/read.php?changed_since=$since&limit=1000"
```

`changed_since` is a day, such as `2026-12-14`, or a day and time. A time is in [ITFlow's timezone](/admin/settings#localization) unless it says otherwise: end it with `Z` for UTC, or with an offset such as `-05:00`. In an address, a `+` has to be sent as `%2B`. Keep the time each run starts, not the time it ends, so nothing that changes while it runs is missed.

Most lists take it, and the endpoint's page says when one does. Two things it can't tell you:

- **What was deleted.** A deleted record isn't in any list.
- **What was archived**, on a list that [leaves archived records out](#archived).

To catch those, read the whole list now and then, and remove what's no longer in it.

## The client a request is for {#client-id}

Most records belong to a client, and `client_id` says which one.

- **On a read**, `client_id` narrows the list to that client, such as `assets/read.php?client_id=1`. It only ever narrows. A key never sees more than its agent can. `client_id=0` lists records that belong to no client, such as your own vendors.
- **On a write**, `client_id` is the client the record belongs to. A create puts the record under that client. An update, archive, delete, resolve or close only finds the record when `client_id` is the record's own client. Leave `client_id` out, or send `0`, for records that belong to no client.

When a key's agent can see only some clients, every write has to name one of those clients. See [Keys and permissions](/api/permissions#clients).

## Archived records {#archived}

Some reads leave archived records out, and some include them:

| Leave archived records out | Include them |
|---|---|
| documents, domains, locations, networks, licenses, vendors | clients, contacts, assets, credentials, certificates, racks, asset and contact notes, files, contracts |
| services, technicians, taxes, tags, categories, roles, calendars, accounts - unless you add `archived=1` | tickets, invoices, quotes, products, expenses, payments, projects |
| ticket replies - unless you add `include_archived=1` | |

Check `..._archived_at`, such as `client_archived_at`, to tell the archived ones apart. Clients, contacts, locations, credentials, documents, domains, networks, licenses, certificates, services, vendors, products, projects, racks, asset and contact notes and files have to be archived before they can be deleted.

## Errors {#errors}

| HTTP status | Means |
|---|---|
| 200, with `"success": "False"` | Nothing was found, or nothing was changed. On older endpoints, also a required field that was missing or a duplicate. `message` says which kind. |
| 400 | Something sent won't do, or something needed is missing. `message` says what. |
| 401 | No key, a key that's wrong or has expired, or a key in the address. With no key at all, the body is empty. |
| 403 | The key's agent isn't allowed to do it. `message` says what's missing. |
| 405 | The wrong method, such as GET on a create |
| 500 | ITFlow ran into an error. See [When something goes wrong](/install/troubleshooting#error-logs). |

The messages you'll see most:

- **"No resource (for this client and company) with the specified parameter(s)."** Nothing matched, or nothing the key's agent can see. An empty list looks the same.
- **"Auth success but insert query failed, ensure ALL required variables are provided..."** A create was turned down. A required field is missing, the record would be a duplicate, or the client doesn't exist.
- **"Auth success but update query failed/returned no results..."** An update found nothing to change. The id or `client_id` is wrong, or the ticket is closed. An update that sends only values the record already has comes back like this too.
- **"Auth success but delete query failed..."** The id or `client_id` is wrong, or the record hasn't been archived first.

ITFlow writes each failed call to [Admin > Logs > App Logs](/admin/logs#app-logs), with the endpoint and the key's name.

## What ITFlow records {#logging}

- Every change made through the API is in [Admin > Logs > Audit Logs](/admin/logs) under the key's agent, marked "via API" with the key's name. Ticket changes are also in the ticket's history.
- [Admin > Users > API Keys](/admin/api-keys) shows when each key was last used and from where, and its calls by day and endpoint.
- Calls with a wrong or expired key are logged too. When 10 come from one address in 10 minutes, ITFlow alerts your admins - see [Security and sign-in](/admin/security#failed-sign-ins).
