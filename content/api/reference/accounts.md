---
title: Accounts
description: Your bank accounts, cards and cash, with their balances.
---

They're your business's own, not a client's, so a key whose agent can see only some clients can't change them. See [Accounts](/finance/accounts).

## GET read.php - List accounts

Needs: Read on Financial

Lists your accounts, or gets one. Each has its `balance` today: the opening balance with every payment, income, expense and transfer on it.

| Parameter | Type | Notes |
|---|---|---|
| `account_id` | id | Just this account, archived or not |
| `archived` | yes or no | `1` to include archived accounts |

### Example: List

```request
{}
```

```response 200
{
  "success": "True",
  "count": 6,
  "data": [
    {
      "account_id": 3,
      "account_name": "Business Savings",
      "account_type": 2,
      "account_currency_code": "USD",
      "opening_balance": 42000,
      "balance": 95121,
      "account_description": "Tax and reserve holding",
      "account_notes": null,
      "account_created_at": "2024-12-01 09:00:00",
      "account_archived_at": null
    },
    {
      "account_id": 5,
      "account_name": "Business Visa",
      "account_type": 3,
      "account_currency_code": "USD",
      "opening_balance": 0,
      "balance": -1017.23,
      "account_description": "Company card for subscriptions, supplies and meals",
      "account_notes": null,
      "account_created_at": "2024-12-01 09:00:00",
      "account_archived_at": null
    },
    {
      "account_id": 1,
      "account_name": "Cash",
      "account_type": 4,
      "account_currency_code": "USD",
      "opening_balance": 0,
      "balance": 1000.5,
      "account_description": null,
      "account_notes": null,
      "account_created_at": "2026-12-13 19:57:50",
      "account_archived_at": null
    },
    {
      "account_id": 4,
      "account_name": "Merchant Settlement",
      "account_type": 5,
      "account_currency_code": "USD",
      "opening_balance": 0,
      "balance": 191616,
      "account_description": "Card and online payments waiting to be paid out",
      "account_notes": null,
      "account_created_at": "2024-12-01 09:00:00",
      "account_archived_at": null
    },
    {
      "account_id": 6,
      "account_name": "Old PayPal",
      "account_type": 5,
      "account_currency_code": "USD",
      "opening_balance": 0,
      "balance": 0,
      "account_description": null,
      "account_notes": null,
      "account_created_at": "2026-12-23 12:38:08",
      "account_archived_at": null
    },
    {
      "account_id": 2,
      "account_name": "Operating Checking",
      "account_type": 1,
      "account_currency_code": "USD",
      "opening_balance": 18500,
      "balance": 374009.35,
      "account_description": "Day to day business banking - client payments in, bills out",
      "account_notes": null,
      "account_created_at": "2024-12-01 09:00:00",
      "account_archived_at": null
    }
  ]
}
```

## POST create.php - Create an account

Needs: Modify on Financial

Adds an account.

| Field | Type | Notes |
|---|---|---|
| `account_name` | text, required | Its name - no other account can have it |
| `account_type` | choice: 1, 2, 3, 4, 5, 6, required | `1` Checking, `2` Savings, `3` Credit card, `4` Cash, `5` Payment processor or `6` Other |
| `account_currency_code` | text | Such as `USD`. Your company's if you leave it out. It stays once money is on the account. |
| `opening_balance` | number | What was in it when you started. Owed on a card is below 0. |
| `account_description` | text | What it is for |
| `account_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "account_name": "Payroll Checking",
  "account_type": 1,
  "opening_balance": 2500
}
```

```response 200
{
  "success": "True",
  "count": "1",
  "data": [
    {
      "insert_id": 7
    }
  ]
}
```

## POST update.php - Update an account

Needs: Modify on Financial

Changes an account. Only what you send changes.

| Field | Type | Notes |
|---|---|---|
| `account_id` | id, required | The account |
| `account_name` | text | Its name - no other account can have it |
| `account_type` | choice: 1, 2, 3, 4, 5, 6 | `1` Checking, `2` Savings, `3` Credit card, `4` Cash, `5` Payment processor or `6` Other |
| `account_currency_code` | text | Such as `USD`. Your company's if you leave it out. It stays once money is on the account. |
| `opening_balance` | number | What was in it when you started. Owed on a card is below 0. |
| `account_description` | text | What it is for |
| `account_notes` | long text | Anything worth knowing |

### Example: Example

```request
{
  "account_id": 3,
  "account_description": "Three months' costs"
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST archive.php - Archive an account

Needs: Modify on Financial

Archives an account. It has to be empty, and not the one online payments go into.

| Field | Type | Notes |
|---|---|---|
| `account_id` | id, required | The account |

### Example: Example

```request
{
  "account_id": 6
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST unarchive.php - Unarchive an account

Needs: Modify on Financial

Brings an archived account back.

| Field | Type | Notes |
|---|---|---|
| `account_id` | id, required | The account |

### Example: Example

```request
{
  "account_id": 6
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```

## POST delete.php - Delete an account

Needs: Full on Financial

Deletes an account that nothing has ever been on. [Archive](/api/accounts/archive) one with history instead.

| Field | Type | Notes |
|---|---|---|
| `account_id` | id, required | The account |

### Example: Example

```request
{
  "account_id": 6
}
```

```response 200
{
  "success": "True",
  "count": 1
}
```
