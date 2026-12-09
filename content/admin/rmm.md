---
title: RMM providers
description: Bring your RMM's devices into ITFlow as assets and keep them up to date, see whether each is online, have its alerts open tickets, and bill per managed device - with Tactical RMM.
where: Admin > Integrations > RMM Providers
access: Admins
---

ITFlow reads your RMM, so the devices it looks after are your clients' assets without typing them in. Tactical RMM is the RMM it knows. Once it's set up:

- Each client you link has its devices as assets - matched to the ones you already have, and kept up to date. See [What comes in](#what-comes-in).
- An asset shows whether the device is online, who's signed in and what needs attention, with **Take Control** to open a remote session. See [On the asset](#on-the-asset).
- Alerts can open tickets, and resolve them when they clear. See [Alerts open tickets](#alerts).
- A recurring invoice can bill per managed device. See [Bill per managed device](#billing).

## Before you start

ITFlow reads Tactical's API with an API key. In Tactical RMM:

1. Make a user just for ITFlow, with a role that has **List Clients** and **List Agents** - and **List Alerts**, if alerts are to open tickets. That's all ITFlow needs. A role limited to some clients shows ITFlow only those.
2. In **Settings > Global Settings > API Keys**, add a key for that user, and copy it.

You also need the address of Tactical's API. Tactical's install puts it at an address starting `api.` on your domain - `https://api.example.com` - beside the dashboard at `rmm.`. ITFlow's server has to be able to reach it.

> [!NOTE]
> The key can do whatever its user can in Tactical, so give that user no more than ITFlow needs.

## Add Tactical RMM

1. In **Admin > Integrations > RMM Providers**, click **New Provider**.
2. **RMM** is **Tactical RMM**. Leave the **Name** as it is, unless you have more than one Tactical - see [More than one](#more-than-one).
3. On **Connection**, enter the **API address** and the **API key**. The **Dashboard address** can stay empty when it's the API's address with `rmm.` for `api.`.
4. On **Asset types**, pick what **Desktops**, **Laptops**, **Servers** and **Virtual machines** come in as - ITFlow's own types, or one of [your own](/admin/asset-types) such as a Workstation. Leave them as they are to keep ITFlow's.
5. Click **Create**. ITFlow tries the key, brings in Tactical's clients and opens its **Clients** page. If something is wrong, it says what - a key Tactical turned away, or an address that isn't Tactical's API.

![The New RMM Provider window](adm-rmm-provider-form.webp "New RMM Provider: which RMM, and its API address and key - its alerts and the asset type each kind of device comes in as are on their own tabs")

No devices come in yet. They come in once you link their client.

## Link its clients {#link}

A provider's **Clients** page lists the RMM's clients and the ITFlow client each is linked to. A client's devices come in once it's linked, and not before.

![A provider's Clients page](adm-rmm-clients.webp "Tactical's clients: three linked, two with a client of the same name suggested, and one with no match")

- A client with the same name in ITFlow is suggested - "Blue Mountain Brewing" for your Blue Mountain Brewing Co. Click the suggestion to link it.
- **Pick** links it to any of your clients.
- **⋮ > Link the suggested**, at the top, links every suggestion at once.

Linking brings the client's devices in straight away, and says how many came in and how many matched assets you had. After that they're kept up to date every 15 minutes, or with **Sync Now**.

The tabs show **All**, **Not linked** and **Linked** - and **Gone from Tactical** once a client Tactical had is no longer there.

Leave a client unlinked - your own bench machines, say - and its devices stay out of ITFlow.

## What comes in {#what-comes-in}

Each device becomes one of its client's assets. When the client has the asset already, it's matched:

1. by serial number,
2. or by name, when only one of the client's assets has it.

A matched asset keeps what it has - only what it's missing is filled in. Otherwise a new asset is made, with its name, type, make and model, serial number, operating system, IP address, CPU and storage. Its type is worked out from what Tactical says - virtual machine, server, laptop or desktop - and is the type the provider's **Asset types** has for it. Its location is the client's location named like its site in Tactical, if there is one.

After that, each of those details follows Tactical - a device renamed in Tactical is renamed here - until you change it in ITFlow. A detail you've changed stays as you set it, and an empty detail in Tactical never empties one here. The asset's **History** tab says what Tactical changed. Change the provider's **Asset types** later and the assets whose type Tactical set follow at the next sync. Recurring invoice lines that count [managed devices](#billing) by type count the new type, so check them.

If a device was matched to the wrong asset, or came in as a new one beside the asset you had for it, link it to the right one - see [Link to another asset](#link-to-another-asset).

## On the asset {#on-the-asset}

An asset from Tactical shows whether the device is **Online**, **Offline** or **Overdue** beside its status. Its **Tactical RMM** card has when it was last seen, who's signed in, how long it's been up, its public IP, its site and its agent, and what needs attention: a reboot waiting, patches waiting, checks failing, and alerts with their tickets.

![An asset from Tactical RMM](doc-asset-rmm.webp "A desktop from Tactical: online, who's signed in with Assign to assign it to them, a failing check, and the ticket its alert opened")

- **Take Control** opens Tactical's remote session for the device, in a new tab. Its menu has **Open in Tactical RMM** and **Remote Background**.
- The asset's quick look has the same state, and **Take Control**.
- On the [assets list](/documentation/assets#the-assets-list), a dot after a device's name says how it is - green online, grey offline, red overdue. The **Tactical RMM** filter shows the ones online, offline or overdue, the ones that need a reboot, have patches waiting or have checks failing, every device in Tactical, or the assets that aren't in it.

The card shows what Tactical said at the last sync, and says when that was.

### Who it's assigned to {#assign}

When the person signed in is one of the client's contacts and the asset isn't assigned to them yet, the card offers **Assign** with their name. Click it to assign it to them - as well as anyone it's assigned to already. The username is matched to the contact's email, or to their name - `RDG\mwhitfield`, `marla.whitfield` and `AzureAD\MarlaWhitfield` are all Marla Whitfield. Nothing is offered when no contact matches, or when more than one could.

To do it for many assets at once, tick them on the assets list and use **Bulk Action > Assign Signed-in Users**. Only assets with nobody assigned are changed, and the message says how many were assigned and how many had nobody to match.

### Link to another asset {#link-to-another-asset}

When a device is linked to the wrong asset - or came in as a new asset beside the one you'd already entered for it - use **⋮ > Link to another asset** on its card. Pick the asset it is. Assets another device from Tactical already has can't be picked.

![The Link to another asset window](doc-asset-rmm-link.webp "Link to another asset: the asset it is, and archiving the one Tactical made for it")

The asset you pick keeps its name and what you've entered, and gets what it's missing from Tactical straight away. Tick **Archive** to archive the asset the device had - it's ticked when Tactical made that asset for this device. The message has **Undo** for the archive. Both assets' history says what was linked.

## On the client overview {#client-overview}

A client with devices in Tactical has a **Tactical RMM** card on its [overview](/clients/overview#technical), beside **Assets**: how many are online, offline and overdue, and how many need a reboot, have patches waiting or have checks failing. Each line opens the client's assets list showing those devices. Devices that are overdue are also counted under **Needs attention**.

![The Tactical RMM card on a client's overview](cl-overview-rmm.webp "A client's overview: their assets by kind, and their devices in Tactical - online, offline, overdue and what needs a look")

## When devices come and go {#devices-come-and-go}

- **A device Tactical no longer has** keeps its asset, marked **No longer in Tactical RMM** - its agent was removed, or it moved to a client that isn't linked. If it comes back, it picks up where it was.
- **Most of a client's devices gone at once** - three or more, and at least half of them - are kept as they were for a day. That is far more often Tactical, or a change to what its API key can see, than the devices themselves, and marking them gone would drop them from [managed device](#billing) counts. The provider's row names the client and how many, and the sync shows as failed until it is sorted out. Still missing after a day, they are marked gone. If a client really has gone, unlink it.
- **An agent reinstalled in Tactical** is a new device there. ITFlow matches it to the asset the old agent had, by its serial number or name, so you don't get a second one.
- **A device moved to another linked client in Tactical** is matched or made at that client. The asset it had stays with the first client, no longer kept up, and its history says where the device went.
- **An asset you delete in ITFlow** isn't made again by the next sync. To have it back, use **⋮ > Bring back** on its client's row on the **Clients** page - it's there as soon as you've deleted it.
- **Linking a client to another of yours** brings its devices in there. The assets made for the first client stay with it, no longer kept up - archive them if they were never theirs.
- **Unlink** stops its devices coming in. Their assets stay, with what Tactical last said, but ITFlow no longer counts them as in Tactical - no dot, card or **Take Control**, and they stop counting as managed devices. Link the client again and its devices are matched back to the same assets.
- An archived client's devices aren't brought in.

## Alerts open tickets {#alerts}

Tactical's alerts can open tickets. In the provider's **Edit**, on **Alerts**, set **Alerts open tickets**:

| Setting | Opens tickets for |
|---|---|
| **Off** | nothing |
| **Errors** | errors |
| **Errors and warnings** | errors and warnings |
| **Every alert** | errors, warnings and informational alerts |

and, if you like, the **Ticket category** they go in.

ITFlow looks for new alerts every minute. A new alert on a device of a linked client opens a ticket for that client, on the device's asset:

- **High** priority for an error, **Medium** for a warning, **Low** for the rest.
- The alert's message is the subject. The description has its severity, when it was raised, the device and its site, and a link to the device in Tactical.
- It has no contact, and nothing is emailed to the client. The address in **Email new tickets to** hears about it, as about any new ticket - see [Ticket settings](/admin/tickets#ticket-settings).

![A ticket opened by an alert](sd-ticket-rmm.webp "A ticket opened by a Tactical alert: the alert as its subject and description, in the category picked for alert tickets")

**The same alert again** - the same check failing on the same device - goes on the ticket it opened, as a note, while that ticket isn't closed. A resolved one is reopened. A check that keeps failing doesn't fill your queue.

**When the alert clears**, its ticket gets a note and is resolved - unless:

- someone has replied on it or written a note,
- someone moved it to another status, such as **On Hold**,
- or another alert on it is still open.

Then it gets the note and is left as it is, for whoever is working on it.

The alerts ITFlow sees are the ones in Tactical's dashboard. Each check's and agent's alert settings, or its alert template, decide which those are.

> [!NOTE]
> Alerts already open when you turn this on don't open tickets - nor do ones raised before their client was linked, or while the provider was off. Only new ones do.

## Bill per managed device {#billing}

A recurring invoice line can count the client's devices in Tactical: set its **Quantity from** to **Managed devices**. It can count only some types - Desktop and Laptop for a managed workstation, Server and Virtual Machine for a managed server - or only those with a tag. A device Tactical no longer has stops counting at the next invoice, and a [network platform's](/admin/network-platforms) gateways, switches and access points never count. See [Recurring invoices](/billing/recurring-invoices#bill-per-user-per-device-or-per-seat).

![The Edit Line window, counting managed servers](bill-edit-line-managed.webp "Edit Line: a per-server line counting the client's servers in Tactical")

A product counted **Per managed device** bills that way on any recurring invoice you add it to.

## The provider {#the-provider}

![RMM Providers](adm-rmm-providers.webp "RMM Providers: how many of its clients are linked, its devices in ITFlow, which alerts open tickets, and when it last synced")

The list shows each provider, how many of its clients are linked and how many have a suggestion waiting, how many of its devices are assets here and how many are overdue, which alerts open tickets, and when it last synced. Hover over the sync to see what it brought in.

From a provider's menu:

- **Clients** - its [Clients page](#link).
- **Edit** - its name, addresses, key and alerts. Leave the key empty to keep the saved one. Which RMM it is can't be changed.
- **Sync Now** - bring in its linked clients' devices now.
- **Test the Connection** - whether Tactical takes the key, and how many clients and devices it sees.
- **Open Tactical** - its dashboard.
- **Turn Off** - nothing is brought in, and its alerts don't open tickets. Assets keep what it last said. When it's on again, alerts that came up while it was off don't open tickets.
- **Delete** - the links between its clients and yours are forgotten, and assets no longer show what it says. The assets and tickets stay. If recurring invoice lines bill its devices, it says how many first - look at them after.

### More than one {#more-than-one}

Add each Tactical server as a provider of its own, with a name of its own - "Tactical - East" and "Tactical - West", say. A device both have is one asset, with a card for each. A managed-device line can count every provider's devices, or one's.

## Syncing {#syncing}

Two jobs in [Maintenance > Cron](/admin/maintenance#cron) do the work:

| Job | Runs | Does |
|---|---|---|
| RMM Sync | every 15 minutes | Brings in the devices of every linked client, and keeps their assets up to date |
| RMM Alerts | every minute | Opens tickets for new alerts, and resolves them when the alerts clear |

A sync stops after two minutes and picks up where it left off next time, so a large RMM takes a few runs to bring in at first. If one client's devices can't be fetched, the rest still come in, and that client's devices aren't marked as gone. The same goes for one device that can't be saved: the rest come in, and the provider's row names it. An answer from Tactical that isn't what its API gives - an error page, say - changes nothing.

When something doesn't work - Tactical can't be reached, or the key is turned away - the provider's row says so, and so do [App logs](/admin/logs#app-logs) and the job in **Maintenance > Cron**.
