---
title: Roles and permissions
description: What each role lets its agents see and change - clients, support, credentials, sales, financial, your vendors, purchasing, reports and AI - and making your own roles.
where: Admin > Users > Roles
access: Admins
---

Every user has a role, and the role decides what they can open. ITFlow comes with three - **Administrator**, **Technician** and **Accountant** - and you can change them or make your own.

![The roles list](adm-roles.webp "Roles: what each one opens, and who has it")

Each role shows its access at a glance and the agents who have it - click them to see them in Users.

## What a role can open

Open a role with **Edit**. Its name, description and the **Admin** switch are on **Details**. An **Admin** role opens everything: every part of ITFlow, every client, and **Admin** with users, roles and settings. Any other role has a level for each part, on **What it can open**:

![Editing the Technician role](adm-role-edit.webp "What it can open: a level for each part of ITFlow, with what the level picked allows under it")

| Part | Covers |
|---|---|
| **Clients** | Clients, contacts, locations and their vendors |
| **Support** | Tickets, projects, assets, documentation and the Knowledge Base - and [managed instances](/admin/managed-instances#access), where this ITFlow manages others |
| **Credentials** | Client usernames, passwords and 2FA codes, and the verification codes texted to your number ([Texts > Codes](/service-desk/texts#codes)) |
| **Sales** | Quotes, invoices, recurring invoices and products - and the prices of [parts used on tickets](/service-desk/working-a-ticket#parts) |
| **Financial** | Payments, income, expenses, accounts, budgets and trips |
| **Vendors** | Your own vendors - suppliers, distributors, the colo - with their numbers, accounts and contacts. See [Who sees your own vendors](/clients/vendors#who-sees-them) |
| **Purchasing** | Items to order, purchase orders to vendors and receiving - with invoicing on. See [Purchase orders](/billing/purchase-orders) |
| **Reports** | The reports - each needs access to what it reports on too |
| **AI** | Rewording, summaries and drafts - see [Using AI](/getting-started/ai) |
| **Timesheets** | Everyone's timesheets and the payroll report - with timesheets on. Everyone keeps their own, whatever their level. **Full** approves, sends back and reopens them - see [Timesheets and payroll settings](/admin/timesheets#switch-on) |

The levels are **None**, **Read** (see them), **Modify** (add and change them) and **Full** (delete them too - for **Purchasing**, approve and cancel purchase orders and undo a receipt). Under each part, the window spells out what the level picked allows - "See and copy them · Add, edit and share them" - so there's no guessing. Point at a level for what it adds.

A change applies to the role's agents from the next page they open.

## Make a role

Click **New Role**, or **Copy** an existing role from its menu to start from it - a "Senior Technician" from **Technician** with Full on Support, say. Give it a name and a description, and set the levels.

A role can be archived when nobody should get it any more - agents who have it keep it - and deleted once nobody has it.

> [!TIP]
> Keep **Credentials** to the people who need it. Agents without it can still work tickets and documentation, but can't see or copy client passwords. Every time someone looks at a password, it's in the audit log.
