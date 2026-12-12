---
title: Certificates
description: The SSL/TLS certificates on a client's websites and servers - who issued them, when they expire, and whether they're working - checked every day.
where: Clients > a client > Domains > Certificates
---

ITFlow keeps track of the certificates that secure a client's websites, remote access gateways and other services. It connects to each host every day, records what certificate it serves, and lets you know when one is about to expire or stops working.

## The certificates list

![Certificates across every client](doc-certificates.webp "Certificates: the host, who issued it, when it expires and how its last check went")

Each row shows the host it's served on and the client's domains it covers, the issuer, when it expires and how the last check went. The button beside the domains changes them. The tabs are **Favorites**, **Expiring soon**, **Expired**, **Problems** and **Not checked**. Tick certificates and use **Bulk Action > Check Now** to check several at once.

## Add a certificate

1. Open the client, go to **Domains**, open the **Certificates** tab and click **New Certificate**.
2. On **Certificate**, type the **Host** - such as `remote.ravenwooddental.example` - and click **Check**. ITFlow connects to it and fills in what it serves: the issuer, the dates and the names it covers.
3. If ITFlow can't reach the host - it's only on the client's own network - use **Paste or by hand**: paste the certificate (PEM), or type the **Issuer** and **Expires** date yourself. The star at the end of the **Name** box makes it a favorite.
4. Pick the **Domains** it covers - one, or each a certificate for several domains has names under, such as a SAN certificate for `example.com` and `example.net`. Left empty, it covers the client's domains its host and the names it covers are under, and **Check** fills them in. Add notes.
5. Click **Create**.

![The New Certificate window](doc-certificate-form.webp "New Certificate: check the host, or paste the certificate if ITFlow can't reach it")

To add many at once, use **Import**, under the arrow beside **New Certificate**, with a CSV spreadsheet. **Domains** takes the client's domains by name, separated by commas - added to the ones it has. Imported certificates with a host are checked by the background checks. See [Importing from a spreadsheet](/getting-started/importing).

## Checks

**Check Now** (on the certificate's quick look, or in Bulk Action) connects to the host and records what it serves: the issuer, the dates, the names covered and the fingerprint. The result is one of:

| Result | Meaning |
|---|---|
| **OK** | A valid, trusted certificate that covers the host's name |
| **Name mismatch** | The certificate doesn't cover the name you check it at |
| **Untrusted** | Self-signed, or from an issuer browsers don't trust |
| **Expired** | Past its end date |
| **Unreachable** | ITFlow couldn't connect to the host |

Certificates are checked every day, and you get a notification when a good one goes bad. The client's overview has a **Certificate problems** box.

> [!NOTE]
> Short-lived certificates - valid for 100 days or less, such as Let's Encrypt - renew themselves. ITFlow only counts them as expiring soon inside 20 days, and skips the usual 45-day warning.
