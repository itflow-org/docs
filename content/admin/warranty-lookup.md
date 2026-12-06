---
title: Warranty lookup
description: Fill in an asset's warranty and purchase dates from its serial number - asked of Dell, HP or Lenovo, for one asset on its form or many at once from the Assets list.
where: Admin > Integrations > Warranty Lookup
access: Admins set it up; agents who can edit assets look up
---

ITFlow can ask an asset's manufacturer when its warranty runs out, by its serial number, and fill in its **Warranty expires** and **Purchased** dates. Dell, HP and Lenovo are the makers it knows. An admin sets up the ones you use in **Admin > Integrations > Warranty Lookup**, and then any agent who can edit assets can look one up on its form, or many at once from the Assets list.

Only empty dates are filled in. A warranty or purchase date already on an asset is never changed by a lookup.

![Admin > Integrations > Warranty Lookup](adm-warranty.webp "Warranty Lookup: a key for Dell and HP, none for Lenovo, and a Save and test for each")

## Which assets {#which}

An asset is looked up by its **Make** - Dell, HP or Lenovo. With no make, its **Model** decides: Latitude, OptiPlex, Precision, PowerEdge and Dell's other families; ThinkPad, ThinkCentre, IdeaPad and Lenovo's others; EliteBook, ProBook, ZBook, EliteDesk and HP's others. HP Enterprise (HPE) servers aren't looked up - HP's warranty service doesn't cover them.

It needs its **Serial number** - a Dell's service tag.

## Set it up {#setup}

In **Admin > Integrations > Warranty Lookup**, under Integrations, set up each maker you have assets from. Each has a box for a serial number to try and **Save and test**, which saves what you've put in and looks that serial number up straight away, so you can see the key works. The page shows **On** beside each maker that's ready.

### Dell {#dell}

Dell answers through its TechDirect Warranty API, which needs a key.

1. Sign in to [TechDirect](https://techdirect.dell.com) with your company's account and, under **Services > APIs**, ask for the **Warranty** API. Dell approves it by hand, usually within a few days, and gives you a **Client ID** and a **Client secret**.
2. In **Admin > Integrations > Warranty Lookup**, enter them under **Dell**.
3. Type a service tag of one of your Dells in the box below and click **Save and test**.

### Lenovo {#lenovo}

Lenovo needs no key: ITFlow asks Lenovo's support site, the way its own pages do, so the lookup button shows on every asset form once ITFlow is updated. It only asks Lenovo when someone clicks it.

> [!NOTE]
> This isn't an API Lenovo offers, so it can stop working when Lenovo changes its site. ITFlow then says it can't read Lenovo's warranty page.

### HP {#hp}

HP answers through the HP Warranty API, which needs a key.

1. Register at [developers.hp.com](https://developers.hp.com), then email warrantyapi.customers@hp.com to ask for access to the Warranty API. HP approves each request by hand, and doesn't give it to every IT company - a company looking after its clients' devices may be turned down.
2. Enter the **API key** and **API secret** HP gives you under **HP**.
3. Type the serial number of one of your HPs in the box below and click **Save and test**.

HP works through each lookup as a job, so its answers can take a few minutes. **Save and test** waits up to 30 seconds for it; if HP is still working through it then, it says so - test again in a minute.

To stop looking up a maker, empty its Client ID or API key and save - its secret is forgotten too. Keys are kept encrypted.

## Look up one asset {#one}

1. Open the asset's edit form and make sure it has its **Make** (or **Model**) and **Serial number** on **Details**.
2. On **Purchase**, click the search button beside **Warranty expires**.
3. ITFlow says what the manufacturer said - when it's covered until, with which coverage, and from when - and fills in **Warranty expires** and **Purchased** if they're empty.
4. Click **Save** to keep them. Nothing is saved until you do.

A date that's already there stays, and the manufacturer's is offered beside it instead - click **Use 2026-05-09 for Warranty expires**, say, to take it.

## Look up many {#many}

1. On the client's **Assets**, or **Across Clients > Assets**, tick the assets.
2. Choose **Bulk Action > Look Up Warranty**.
3. The window lists each asset with what its manufacturer said as the answers come in, and ends with how many were filled in.

The dates are saved as they're filled in. Keep the window open until it says **Done** - closing it stops the lookup, and the list reloads with the new dates. HP's answers come last, as HP takes a few minutes. Assets that aren't Dell, HP or Lenovo, have no serial number, or are of a maker that isn't set up are listed with why and left alone.

## What's filled in {#filled}

- **Warranty expires** - when the last of its coverage ends. A Dell or HP's extended coverage counts, and so does a Lenovo's active contract, such as Premier Support, while expired contracts don't.
- **Purchased** - when its warranty began. For a Dell, the day Dell shipped it.

Each date a lookup fills in is noted in the asset's **History**, with who looked it up and the coverage, and in the audit log.

## When it can't {#problems}

| It says | What to do |
|---|---|
| **Dell doesn't know service tag ...** | Check the tag on the Dell - it's seven letters and numbers. |
| **... has no warranty for it** | The maker knows the device but has no coverage for it - often one bought second-hand or very old. |
| **Lenovo doesn't know serial number ...** | Check the serial number - it's on the label underneath, beside **S/N**. |
| **HP doesn't know serial number ... - it may need the product number** | HP knows some serial numbers only with the product number beside them, which ITFlow doesn't send. Look that one up on [support.hp.com](https://support.hp.com). |
| **Dell answered HTTP 401 ... check its key** | The key is wrong or Dell has withdrawn it - enter it again in Admin > Integrations > Warranty Lookup. |
| **Lenovo's warranty page has changed - ITFlow can't read it** | Lenovo changed its site. Look it up on [pcsupport.lenovo.com](https://pcsupport.lenovo.com) for now. |
| **HP is taking too long - try again later** | HP's job didn't finish within 15 minutes. Try again later. |
| **... lookups aren't set up** | An admin hasn't set that maker up in Admin > Integrations > Warranty Lookup. |

Only the serial number is sent to the maker. The lookup runs from your ITFlow server, so it needs to be able to reach `apigtwb2c.us.dell.com`, `warranty.api.hp.com` and `pcsupport.lenovo.com`.

Warranty Lookup is part of **IT documentation**. While that [module](/admin/settings#modules) is off, it leaves the admin menu and the lookup buttons go.
