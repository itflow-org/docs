---
title: Security
description: The sign-in page, a login key for agents, how long two-step sign-in remembers a browser, passkeys, alerts for failed sign-ins, API keys in the address, and the rules for shared links.
where: Admin > Settings > Security
access: Admins
---

**Admin > Settings > Security** sets how your team signs in, and the rules for sharing passwords outside ITFlow.

![Security settings](adm-security.webp "Security: the sign-in page, two-step sign-in, passkeys, failed sign-ins, API keys and shared links")

## The sign-in page

Agents and client contacts sign in on the same page.

- **Sign-in page message** - shown above the sign-in form, such as "Authorised users only".
- **Require a login key** - agents can then sign in only from the address with your **Login key** in it, such as `https://itflow.example.com/login.php?key=SUMMIT`. Without the key, the page is for client contacts only, which keeps the agents' sign-in out of sight. Pick a key that's easy for your team to remember.

To let people sign in with their Microsoft 365, Google Workspace or Nextcloud account, or their mail password, see [Identity providers](/admin/identity-providers).

## Two-step sign-in

Each agent sets up two-step sign-in - a code from an authenticator app - from their own account. **Remember a browser for** so many days lets them skip the code on a browser they've used before. Each agent can see and forget their remembered browsers in their own security settings.

To make it compulsory, require it for each user, or several at once - see [Users](/admin/users#two-step-sign-in). For portal contacts, see [Client portal settings](/admin/client-portal).

## Passkeys {#passkeys}

Agents and client contacts can sign in with a passkey - their fingerprint, face or PIN - instead of their email and password. Each adds their own, with their password: agents under [Account > Security](/getting-started/account#passkeys), and contacts under **Your Account** in the client portal. A passkey counts as two-step sign-in, so it meets the requirement wherever you require it.

**Sign in with passkeys** is on. Switched off, the sign-in page doesn't offer passkeys and they don't sign anyone in, but the ones already added are kept for when you switch it back on.

Passkeys are made for your ITFlow's address - the one shown here - and only work there, over HTTPS. If you move ITFlow to a new address, everyone adds theirs again. Failed passkey sign-ins count towards the same limit as passwords, below.

## Failed sign-ins

Failed sign-ins are counted over 10 minutes, from one address or against one account, and an address is turned away after 15. **Tell admins** after so many failed sign-ins sends each admin a notification and an email.

**Admin > Logs > Sign-ins** shows who signs in from where, and which addresses are being turned away - see [Users](/admin/users#sign-ins).

## API keys {#api-keys}

Older scripts send their [API key](/admin/api-keys) in the address, as `?api_key=`. Your web server's access log keeps the address of every request, so the key ends up there in plain text. A key in the `X-API-Key` header isn't logged.

**Take API keys in the address** - with it off, a call with its key in the address is turned away, with a message to send the key in the header, and logged in the audit log. ITFlow updated from an earlier release keeps it on if it had API keys that still worked, so nothing using them stopped. A new ITFlow starts with it off.

Before you turn it off, check [Admin > API Keys](/admin/api-keys#address): it flags each key sent in the address in the last 30 days. Move those scripts to the header and give each a new key, then turn it off.

## Shared links

The rules for [shared links](/documentation/shared-links) - logins, notes and files sent outside ITFlow:

- **Longest a shared link can last** - the longest an agent can pick. A link stops working then, or sooner.
- **Shared passwords need a passphrase or code** - a shared password or secure note then opens only with a passphrase the agent gives, or a code emailed to the person it's for.

## Links in emails {#links-in-emails}

The emails about a ticket, an invoice or a quote have a link that opens it without signing in - see [The ticket link in emails](/portal/tickets#ticket-link). Anyone with the email can use it, forwarded on or kept for years. **Links stop working** says how long after it's done:

- a ticket - after it's closed. Reopened, its link works again.
- an invoice - after it's paid in full.
- a quote - after it's accepted, declined or invoiced, or it ran out without an answer.

30, 60, 90 (to start with), 180 days or a year - or **Never**, so they keep working as they always did. Open tickets, unpaid invoices and quotes waiting for an answer always work, and emailing an invoice or quote again counts from then. An expired link says so, and points to the client portal when it's on - signed in, clients see all of them as always.

> [!TIP]
> Everything sensitive is in the audit log: every time someone looks at or copies a password, shares something, or exports data. See [Logs](/admin/logs).
