---
title: Credentials
description: The logins you keep for clients - usernames, passwords, 2FA codes and where each one opens - kept encrypted, with every look recorded, or with a link to the client's own password manager instead.
where: Clients > a client > Credentials
---

Credentials are the logins you hold for a client: the firewall admin, the Microsoft 365 global admin, the backup console, a supplier's portal. ITFlow stores them encrypted, shows a password only when you ask for it, and records every time someone looks.

## The credentials list

![A client's credentials, with logins, what each is for and when the password last changed](doc-credentials.webp "Credentials: the login, what it's for, and how old the password is")

- **Tabs**: **Favorites**, **No 2FA**, **Not changed in 90 days**, **Reused password** (see [Reused passwords](#reused)), **Shared** (logins you've sent as a [shared link](/documentation/shared-links)) and **External** (passwords kept in the [client's own vault](#external)).
- **Login** shows the username with a copy button, the password as dots - click the eye to show it, or copy it without showing it - and where it opens, as a link. A login whose password is kept in the client's own vault shows **External** and a link to it there instead.
- **2FA** fetches the current 6-digit code when you click it, so you can sign in without a phone.
- **For** shows the devices, people, vendors, services and licenses the login is for - the first three, and how many more.
- **Changed** shows how old the password is - green when recent, amber, then red when it's due for a change - and when it was last used.

To see every client's credentials, use **Across Clients > Credentials** in the top bar.

## Add a credential

1. Open the client, go to **Credentials** and click **New Credential**.
2. On **Login**:
   - Give it a **Name**, such as "Firewall Administrator". Click the star at the end of the box to make it a favorite, which lists it first and puts it on the client's overview.
   - Type the **Username / ID**.
   - **Password stored** is **In ITFlow** to start with. If the client keeps this password in their own password manager, pick **External vault** - see [Passwords in the client's own vault](#external).
   - Type the **Password / key**, or click the generator to make one - a passphrase or a random password. The strength meter shows how strong it is.
   - Paste the **2FA secret** if it has one. It takes the secret with or without spaces, or the whole `otpauth://` link from the setup QR code, and shows the current code so you can check it's right. It's kept encrypted, as the username and password are.
   - **Opens at** is the address you sign in at. **Also at** is a second address.
3. On **Belongs to**, pick the **Assets** and **Contacts** it's for - as many as share it, such as every switch with the same admin password, or everyone who uses a shared mailbox.
4. On **Details**, add a **Description** and **Tags** - such as Break Glass, Local Admin or Rotate Quarterly.
5. On **Notes**, add anything else.
6. Click **Create**.

![The New Credential window](doc-credential-form.webp "New Credential: the login, what it belongs to, and notes")

![The Belongs to tab of a login the switches and access points share](doc-credential-belongs.webp "Belongs to: every device and person the login is for")

To link a login to another device or person, or to a vendor, service or license, use **Link** on that record's page, or beside **For** in the credential's quick look. Linking it from a second asset or contact adds it there - it stays on the first. **Unlink** takes it off just the one.

To add many at once - from another password manager's export, say - use **Import**, under the arrow beside **New Credential**, with a CSV spreadsheet. See [Importing from a spreadsheet](/getting-started/importing).

## Passwords in the client's own vault {#external}

Some clients keep their passwords in their own password manager - Bitwarden, Vaultwarden, 1Password, Keeper or Passbolt - and won't have them stored anywhere else, often for NIS2 or ISO 27001. You can still keep the login in ITFlow, so everyone sees it exists, its username and what it's for, with a link to where the password is.

In **New Credential**, or **Edit** on one you have, set **Password stored** to **External vault** and paste the **Vault link** - the address of the login in their password manager, starting `https://`. The password and 2FA fields go away: ITFlow keeps no password or 2FA secret for it. Everything else - the name, username, what it belongs to, tags and notes - is kept as for any other login.

![Edit Credential with Password stored set to External vault](doc-credential-external.webp "External vault: the link to the login in the client's password manager, in place of the password")

- Its row, its quick look and everywhere else it's listed show **External** and the vault's address. Click it to open the login there - you sign in to the client's password manager as usual.
- The **External** tab lists them. They aren't counted under **No 2FA** or **Not changed in 90 days**, and aren't compared for reused passwords - those are for the client's vault to look after.
- They can't be shared with **Share** - share them from the client's password manager.
- Moving a login that has a password in ITFlow to an external vault takes its password, 2FA secret and [earlier passwords](#earlier) out of ITFlow when you save. The window says so first.
- To keep a password in ITFlow again, set **Password stored** back to **In ITFlow** and type the password.

To import them, give the link in an **External Vault** column and leave **Password** and **TOTP** empty. The [API](/api/credentials) takes it as `credential_external_url`.

## Look at a password

Click a credential to open its quick look, with the username, the password (hidden until you click the eye), where it opens, its 2FA code, what it's for and its notes.

![The quick look for a firewall login](gs-quicklook.webp "A credential's quick look")

> [!NOTE]
> Every time a password is shown or copied, it's recorded in the audit log under **Data out**. Your admin can see who looked at which password, and when.

## Fill in a login from your browser {#browser}

With the [ITFlow add-on](/documentation/browser-add-on) for Firefox, Chrome or Edge, you don't need to copy a password out of ITFlow to use it. It fills in the login on the site it's for, copies the 2FA code, and offers to save a login ITFlow doesn't have yet to a client. It goes by **Opens at** and **Also at**, so give each login the address you sign in at.

## Change a password

When you change a password on the system itself, record it in ITFlow with **Edit** (in the row's menu or the quick look). It opens on **Login**, where the generator beside **Password / key** makes a passphrase or a random password to copy and set on the system. Saving dates the change so the credential's age starts again, and the password it replaces is kept - see [Earlier passwords](#earlier).

Passwords not changed in 90 days show on the client's overview and on the **Not changed in 90 days** tab - for every client at once from **Across Clients > Credentials**. Sort by **Changed** to see the oldest first.

### Earlier passwords {#earlier}

When a password is changed - with **Edit**, the [browser add-on](/documentation/browser-add-on#update), an import or the API - the one it had is kept, still encrypted. **Earlier passwords**, in the credential's quick look, lists them newest first, with when each was in use and who changed it.

![A credential's quick look with the Reused password warning and an earlier password shown](doc-credential-earlier.webp "Earlier passwords: the one before, shown with the eye, and Put back")

- Click the eye to show one, or copy it without showing it. Each look is recorded, as for the current password.
- **Put back** makes it the password again - for when a change broke something that still used the old one. The password it has now takes its place under Earlier passwords.
- With **Delete** access to credentials, the bin deletes one you don't want kept.

The newest ten are kept for each credential. They go when the credential is deleted.

## Reused passwords {#reused}

The **Reused password** tab picks out the logins whose password another of the same client's logins also has, each marked **Reused** - hover it to see which. A credential's quick look names the others, with a link to each. If one of them leaks, so do the others: give each its own with **Edit**.

ITFlow compares the passwords as the page opens, using your vault key, and keeps nothing about them. Archived credentials, and logins of different clients, aren't compared.

## Send a login to the client

Never email a password. Use **Share** (in the row's menu or the quick look) to send it as a link that works for a set time, can be opened a set number of times, and can ask for a passphrase or a code first. See [Shared links](/documentation/shared-links).

To get a credential *from* the client - their domain registrar, say - use **Ask the Client for a Credential** in the New Credential menu. They get a form to fill in, and what they send waits in Shared Links for you to save.
