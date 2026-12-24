---
title: Certificates
description: SSL certificates, and when they expire.
---

## GET read.php - List certificates

Needs: Read on Support

Lists certificates, or finds one.

| Parameter | Type | Notes |
|---|---|---|
| `certificate_id` | id | Just this certificate |
| `certificate_name` | text | Certificates with exactly this name |
| `client_id` | id | Just this client's certificates |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

### Example: List

```request
{
  "limit": 2
}
```

```response 200
{
  "success": "True",
  "count": 2,
  "total": 37,
  "data": [
    {
      "certificate_id": "1",
      "certificate_name": "www.ravenwooddental.example",
      "certificate_description": "Public website certificate, renewed automatically by the reverse proxy",
      "certificate_domain": "www.ravenwooddental.example",
      "certificate_names": "www.ravenwooddental.example\nravenwooddental.example",
      "certificate_issued_by": "Let's Encrypt",
      "certificate_issued_at": "2026-10-15",
      "certificate_expire": "2027-01-13",
      "certificate_public_key": null,
      "certificate_fingerprint": "95:56:E8:28:7E:08:6D:9F:D4:D0:F1:77:3F:4A:18:80:B1:9E:F0:8E:3D:13:37:78:77:34:B9:54:66:A5:40:10",
      "certificate_check_status": "ok",
      "certificate_notes": "Issued and renewed by the reverse proxy over HTTP-01 - port 80 has to stay open to it.",
      "certificate_favorite": "0",
      "certificate_created_at": "2024-12-07 09:50:00",
      "certificate_updated_at": null,
      "certificate_archived_at": null,
      "certificate_accessed_at": "2026-12-19 15:55:40",
      "certificate_checked_at": "2026-12-12 03:30:00",
      "certificate_client_id": "1",
      "certificate_domain_ids": [
        1
      ]
    },
    {
      "certificate_id": "2",
      "certificate_name": "www.kestrelprecision.example",
      "certificate_description": "Public website certificate, renewed manually at expiry",
      "certificate_domain": "www.kestrelprecision.example",
      "certificate_names": "www.kestrelprecision.example\nkestrelprecision.example",
      "certificate_issued_by": "DigiCert",
      "certificate_issued_at": "2025-12-10",
      "certificate_expire": "2027-01-11",
      "certificate_public_key": null,
      "certificate_fingerprint": "F8:5F:C0:8A:1F:5C:40:AB:35:62:FB:C8:87:16:AA:D6:74:9F:9C:D3:F1:E4:28:5E:6A:53:D7:30:7C:39:A7:CB",
      "certificate_check_status": "ok",
      "certificate_notes": "Renewed by us at expiry - the CSR is generated on the web server and the key never leaves it.",
      "certificate_favorite": "0",
      "certificate_created_at": "2024-12-07 09:50:00",
      "certificate_updated_at": null,
      "certificate_archived_at": null,
      "certificate_accessed_at": null,
      "certificate_checked_at": "2026-12-11 03:30:00",
      "certificate_client_id": "2",
      "certificate_domain_ids": [
        3
      ]
    }
  ]
}
```

## POST create.php - Create a certificate

Needs: Modify on Support

Adds a certificate to a client.

| Field | Type | Notes |
|---|---|---|
| `client_id` | id, required | The client |
| `certificate_name` | text | A name for it. Needed if there's no `certificate_domain`. |
| `certificate_domain` | text | The host it's served on, such as `portal.example.com`, or `portal.example.com:8443` for another port |
| `certificate_public_key` | long text | The certificate itself, as PEM. Its issuer, dates, names and fingerprint are taken from it. |
| `certificate_issued_by` | text | Who issued it, when there's no PEM |
| `certificate_expire` | date | When it expires, when there's no PEM |
| `certificate_domain_ids` | ids | The client's [domains](/api/domains) it covers, as an array or ids separated by commas, such as `"1,4"`. Another client's are left out. Left out or empty, the ones its host and the names it covers are under. |
| `certificate_description` | long text | What it is for |
| `certificate_notes` | long text | Anything worth knowing |
| `certificate_favorite` | yes or no | `1` to make it a favourite |

With a host, ITFlow connects to it as the certificate is saved, and records what it serves.

### Example: Example

```request
{
  "client_id": 1,
  "certificate_name": "Imaging portal",
  "certificate_issued_by": "RDG internal CA",
  "certificate_expire": "2027-09-01"
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 38
    }
  ]
}
```

## POST update.php - Update a certificate

Needs: Modify on Support

Changes a certificate. Only what you send changes - a PEM still has the last word on the issuer, dates and names. Only active certificates can be changed, and what changed goes in its history.

| Field | Type | Notes |
|---|---|---|
| `certificate_id` | id, required | The certificate |
| `client_id` | id, required | The certificate's client |
| `certificate_name` | text | A name for it. Needed if there's no `certificate_domain`. |
| `certificate_domain` | text | The host it's served on, such as `portal.example.com`, or `portal.example.com:8443` for another port |
| `certificate_public_key` | long text | The certificate itself, as PEM. Its issuer, dates, names and fingerprint are taken from it. |
| `certificate_issued_by` | text | Who issued it, when there's no PEM |
| `certificate_expire` | date | When it expires, when there's no PEM |
| `certificate_domain_ids` | ids | The client's [domains](/api/domains) it covers, as an array or ids separated by commas, such as `"1,4"`. Another client's are left out. Left out or empty, the ones its host and the names it covers are under. |
| `certificate_description` | long text | What it is for |
| `certificate_notes` | long text | Anything worth knowing |
| `certificate_favorite` | yes or no | `1` to make it a favourite |

A new host is connected to as it's saved.

`certificate_domain_ids` is the whole list: those sent are the domains it covers and the rest are taken off, an empty one covers the ones its host and names are under, and left out, its domains stay as they are.

### Example: Example

```request
{
  "certificate_id": 37,
  "client_id": 1,
  "certificate_notes": "Renewed each September"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a certificate

Needs: Modify on Support

Archives a certificate.

| Field | Type | Notes |
|---|---|---|
| `certificate_id` | id, required | The certificate |
| `client_id` | id, required | The certificate's client |

### Example: Example

```request
{
  "certificate_id": 37,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a certificate

Needs: Modify on Support

Brings an archived certificate back.

| Field | Type | Notes |
|---|---|---|
| `certificate_id` | id, required | The certificate |
| `client_id` | id, required | The certificate's client |

### Example: Example

```request
{
  "certificate_id": 37,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a certificate

Needs: Full on Support

Deletes an archived certificate for good. Its history and its links to services and domains go with it. It has to be [archived](/api/certificates/archive) first.

| Field | Type | Notes |
|---|---|---|
| `certificate_id` | id, required | The certificate |
| `client_id` | id, required | The certificate's client |

### Example: Example

```request
{
  "certificate_id": 37,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
