---
title: Roles
description: What each role is allowed to do.
---

They're set up in [Admin > Roles](/admin/roles).

## GET read.php - List roles

Needs: Nothing - but only an admin sees every role

Lists roles, with their level in each area.

| Parameter | Type | Notes |
|---|---|---|
| `role_id` | id | Just this role, archived or not |
| `archived` | yes or no | `1` to include archived roles |
| `limit` | number | How many to return. 50 if you leave it out. |
| `offset` | number | How many to skip first, for the next [page](/api/requests#paging). |

A key whose agent is an admin reads every role. Any other key reads only its own agent's role, so an integration can check what it's allowed to do.

`role_levels` gives each area's level: 0 none, 1 Read, 2 Modify and 3 Full. An admin role (`role_is_admin` 1) can do everything, whatever its levels say. `role_agents` is how many active agents have the role.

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
  "data": [
    {
      "role_id": 3,
      "role_name": "Administrator",
      "role_description": "Built-in - Full administrative access to all modules (including user management)",
      "role_is_admin": 1,
      "role_levels": {
        "module_client": 0,
        "module_support": 0,
        "module_credential": 0,
        "module_sales": 0,
        "module_financial": 0,
        "module_vendor": 0,
        "module_reporting": 0,
        "module_ai": 0,
        "module_procurement": 0,
        "module_timesheets": 0
      },
      "role_agents": 1,
      "role_created_at": "2026-12-13 19:57:50",
      "role_updated_at": null,
      "role_archived_at": null
    },
    {
      "role_id": 1,
      "role_name": "Accountant",
      "role_description": "Built-in - Limited access to financial-focused modules",
      "role_is_admin": 0,
      "role_levels": {
        "module_client": 1,
        "module_support": 1,
        "module_credential": 0,
        "module_sales": 1,
        "module_financial": 3,
        "module_vendor": 3,
        "module_reporting": 1,
        "module_ai": 1,
        "module_procurement": 0,
        "module_timesheets": 0
      },
      "role_agents": 1,
      "role_created_at": "2026-12-13 19:57:50",
      "role_updated_at": null,
      "role_archived_at": null
    }
  ]
}
```
