---
title: Security
description: The sign-in page, how long two-step sign-in remembers a browser, passkeys, alerts for failed sign-ins, API keys in the address, and the rules for shared links.
where: Admin > Settings > Security
access: Admins
---

**Admin > Settings > Security** sets how your team signs in, and the rules for sharing passwords outside ITFlow.

![Security settings](adm-security.webp "Security: the sign-in page, two-step sign-in, passkeys, failed sign-ins, API keys and shared links")

## The sign-in page

Agents and client contacts sign in on the same page, at your ITFlow's address with `/login.php`.

- **Sign-in page message** - shown above the sign-in form, such as "Authorised users only".

To let people sign in with their Microsoft 365, Google Workspace or Nextcloud account, or their mail password, see [Identity providers](/admin/identity-providers).

## Two-step sign-in

Each agent sets up two-step sign-in - a code from an authenticator app - from their own account. **Remember a browser for** so many days lets them skip the code on a browser they've used before. Each agent can see and forget their remembered browsers in their own security settings.

Agents who have it on can add a hardware [security key](/getting-started/account#security-key), such as a YubiKey, and tap it instead of typing the code. The app's code still works, so a lost key doesn't lock anyone out.

To make it compulsory, require it for each user, or several at once - see [Users](/admin/users#two-step-sign-in).

**Client contacts must use it**, with the client portal on, asks contacts who sign in to the portal with a password for a code from an authenticator app too. Anyone who hasn't set it up is taken to set it up before anything else. See [Client portal settings](/admin/client-portal#two-step-sign-in).

## Passkeys {#passkeys}

Agents and client contacts can sign in with a passkey - their fingerprint, face or PIN - instead of their email and password. Each adds their own, with their password: agents under [Account > Security](/getting-started/account#passkeys), and contacts under **Your Account** in the client portal. A passkey counts as two-step sign-in, so it meets the requirement wherever you require it.

Passkeys are made for your ITFlow's address - the one shown here - and only work there, over HTTPS. If you move ITFlow to a new address, everyone adds theirs again. Failed passkey sign-ins count towards the same limit as passwords, below.

## Browser add-on {#browser-add-on}

Agents whose role can see credentials can connect Firefox, Chrome or Edge to ITFlow with the [browser add-on](/documentation/browser-add-on), to fill in and save clients' logins. Each connects their own browsers with their password, and unlocks the add-on with a PIN. There's nothing to set up here: their role and clients decide what it shows, and what it opens is in the audit log.

To see every connected browser and disconnect any of them, open [Admin > Users > Browser Add-on](/admin/users#browsers). A new password, an MFA reset, and disabling or archiving an agent stop their add-on too.

## Failed sign-ins

Failed sign-ins are counted over 10 minutes, from one address or against one account. After 10, each admin gets a notification and an email, and an address is turned away after 15.

**Admin > Logs > Sign-ins** shows who signs in from where, and which addresses are being turned away - see [Users](/admin/users#sign-ins).

## API keys {#api-keys}

An [API key](/admin/api-keys) goes in the `X-API-Key` header, which web servers don't write to their access logs. A call with its key in the address, as `?api_key=`, is turned away, with a message to send the key in the header, and logged in the audit log. [Admin > Users > API Keys](/admin/api-keys#address) flags each key sent that way in the last 30 days.

## Links {#shared-links}

How long a link outside ITFlow keeps working. For [shared links](/documentation/shared-links) - logins, notes and files sent outside ITFlow:

- **Longest a shared link can last** - the longest an agent can pick. A link stops working then, or sooner.
- **Shared passwords need a passphrase or code** - a shared password or secure note then opens only with a passphrase the agent gives, or a code emailed to the person it's for.

### Links in emails {#links-in-emails}

The emails about a ticket, an invoice or a quote have a link that opens it without signing in - see [The ticket link in emails](/portal/tickets#ticket-link). Anyone with the email can use it, forwarded on or kept for years. **Links in emails stop working** says how long after it's done:

- a ticket - after it's closed. Reopened, its link works again.
- an invoice - after it's paid in full.
- a quote - after it's accepted, declined or invoiced, or it ran out without an answer.

30, 60, 90 (to start with), 180 days or a year - or **Never**, so they keep working as they always did. Open tickets, unpaid invoices and quotes waiting for an answer always work, and emailing an invoice or quote again counts from then. An expired link says so, and points to the client portal when it's on - signed in, clients see all of them as always.

> [!TIP]
> Everything sensitive is in the audit log: every time someone looks at or copies a password, shares something, or exports data. See [Logs](/admin/logs).
