---
title: Credentials
description: Sign-ins, kept encrypted.
---

Credentials need the **Credentials** area of the role, and the key's credential decryption password as `api_key_decrypt_password` in the JSON body - on reads too. See [Credentials](/api/permissions#credentials).

## GET read.php - List credentials

Needs: Read on Credentials

Lists credentials, or gets one, with their passwords. The decryption password goes in a JSON body, though it is a GET.

| Parameter | Type | Notes |
|---|---|---|
| `api_key_decrypt_password` | password, required | The key's credential decryption password |
| `credential_id` | id | Just this credential |
| `client_id` | id | Just this client's credentials |
| `changed_since` | date and time | Added or changed [since then](/api/requests#changed-since) |
| `order` | choice: newest, oldest | `newest` puts the last one added first. Oldest first if you leave it out. |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

The list includes archived credentials. `credential_asset_ids` and `credential_contact_ids` are the ids of the [assets](/api/assets) and [contacts](/api/contacts) it's linked to.

### Example: One

```request
{
  "api_key_decrypt_password": "YOUR_DECRYPTION_PASSWORD",
  "credential_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1,
  "data": [
    {
      "credential_id": "1",
      "credential_name": "Firewall Administrator",
      "credential_description": "Edge firewall management interface",
      "credential_category": null,
      "credential_uri": "https://192.168.10.1",
      "credential_uri_2": null,
      "credential_username": "msp-admin",
      "credential_password": "A265CDE06D86CE!aA1",
      "credential_otp_secret": "",
      "credential_external_url": null,
      "credential_note": "Local administrator on the edge firewall. Rotated at every quarterly review.",
      "credential_favorite": "1",
      "credential_created_at": "2024-12-08 16:10:00",
      "credential_updated_at": null,
      "credential_archived_at": null,
      "credential_accessed_at": "2026-12-11 11:30:00",
      "credential_password_changed_at": "2026-11-18 16:10:00",
      "credential_folder_id": "0",
      "credential_client_id": "1",
      "credential_asset_ids": [
        1
      ],
      "credential_contact_ids": [
        3
      ],
      "tags": []
    }
  ]
}
```

## POST create.php - Create a credential

Needs: Modify on Credentials

Adds a credential to a client, or one of your own.

| Field | Type | Notes |
|---|---|---|
| `api_key_decrypt_password` | password, required | The key's credential decryption password |
| `credential_name` | text, required | Its name |
| `credential_password` | password | Needed unless it has `credential_external_url` |
| `client_id` | id | The client. Leave it out for one of your own, which needs a key that can see every client. |
| `credential_username` | text | The username |
| `credential_uri` | text | Where it signs in |
| `credential_uri_2` | text | A second place it signs in |
| `credential_otp_secret` | password | The two-step sign-in key, or its `otpauth://` link |
| `credential_external_url` | text | The login's `https://` link in the client's own password manager, when its password is kept there and not in ITFlow. It can't be sent with `credential_password` or `credential_otp_secret`. |
| `credential_asset_ids` | ids | The [assets](/api/assets) it's for, as an array or ids separated by commas, such as `"8,9"`. Another client's are left out. |
| `credential_contact_ids` | ids | The [contacts](/api/contacts) who use it, as `credential_asset_ids` |
| `credential_description` | text | What it is for |
| `credential_note` | long text | Anything worth knowing |
| `credential_favorite` | yes or no | `1` to make it a favourite |
| `credential_vendor_id` | id | A [vendor](/api/vendors) it's for |
| `credential_software_id` | id | A [license](/api/software) it's for |

A field too long to store is turned down with a message that names it, such as "credential_username is too long to store."

### Example: Example

```request
{
  "api_key_decrypt_password": "YOUR_DECRYPTION_PASSWORD",
  "credential_name": "Imaging Server - local admin",
  "credential_password": "Tq7!mV2#pL9w",
  "client_id": 1,
  "credential_username": "rdg-admin",
  "credential_uri": "https://192.168.30.10",
  "credential_asset_ids": [
    8,
    9
  ]
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 122
    }
  ]
}
```

## POST update.php - Update a credential

Needs: Modify on Credentials

Changes a credential. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `credential_id` | id, required | The credential |
| `client_id` | id, required | The credential's client. `0` for one of your own. |
| `api_key_decrypt_password` | password, required | The key's credential decryption password, even when the password isn't changing |
| `credential_name` | text | Its name |
| `credential_password` | password | Needed unless it has `credential_external_url` |
| `credential_username` | text | The username |
| `credential_uri` | text | Where it signs in |
| `credential_uri_2` | text | A second place it signs in |
| `credential_otp_secret` | password | The two-step sign-in key, or its `otpauth://` link |
| `credential_external_url` | text | The login's `https://` link in the client's own password manager, when its password is kept there and not in ITFlow. It can't be sent with `credential_password` or `credential_otp_secret`. |
| `credential_asset_ids` | ids | The [assets](/api/assets) it's for, as an array or ids separated by commas, such as `"8,9"`. Another client's are left out. |
| `credential_contact_ids` | ids | The [contacts](/api/contacts) who use it, as `credential_asset_ids` |
| `credential_description` | text | What it is for |
| `credential_note` | long text | Anything worth knowing |
| `credential_favorite` | yes or no | `1` to make it a favourite |
| `credential_vendor_id` | id | A [vendor](/api/vendors) it's for |
| `credential_software_id` | id | A [license](/api/software) it's for |

`credential_asset_ids` and `credential_contact_ids` are the whole list - those sent are linked and the rest unlinked, an empty one unlinks them all - and left out, the links stay as they are.

Changing `credential_password` records when it changed, for the [credential rotation report](/finance/reports).

Sending `credential_external_url` moves its password to the client's vault - its password, 2FA key and earlier passwords are removed - and sending it empty keeps the password in ITFlow again, with a `credential_password`.

### Example: Example

```request
{
  "credential_id": 1,
  "client_id": 1,
  "api_key_decrypt_password": "YOUR_DECRYPTION_PASSWORD",
  "credential_password": "9xK!tR4#wQz2"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive a credential

Needs: Modify on Credentials

Archives a credential.

| Field | Type | Notes |
|---|---|---|
| `credential_id` | id, required | The credential |
| `client_id` | id, required | The credential's client. `0` for one of your own. |

### Example: Example

```request
{
  "credential_id": 121,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive a credential

Needs: Modify on Credentials

Brings an archived credential back.

| Field | Type | Notes |
|---|---|---|
| `credential_id` | id, required | The credential |
| `client_id` | id, required | The credential's client. `0` for one of your own. |

### Example: Example

```request
{
  "credential_id": 121,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete a credential

Needs: Full on Credentials

Deletes an archived credential for good. Its shared links go with it. It has to be [archived](/api/credentials/archive) first.

| Field | Type | Notes |
|---|---|---|
| `credential_id` | id, required | The credential |
| `client_id` | id, required | The credential's client. `0` for one of your own. |

### Example: Example

```request
{
  "credential_id": 121,
  "client_id": 1
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
