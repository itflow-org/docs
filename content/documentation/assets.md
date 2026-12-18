---
title: Assets
description: Every device you look after - computers, servers, NAS units, switches, firewalls, UPSs, printers, phones - with its hardware, the details its kind has, network details, warranty, who has it and where it is.
where: Clients > a client > Assets
---

An asset is a device: a laptop, a server, a NAS, a switch, a firewall, a UPS, a printer. Its record holds what it is, where it is, who uses it, how to reach it on the network, when it was bought and when its warranty runs out, and the details only its kind of device has - a switch's ports, a UPS's battery, the host a virtual machine runs on - and links it to its tickets, logins, licenses and documents.

## The assets list

![A client's assets list](gs-list.webp "Assets: type tabs, filters, and each device's type, model, IP address, who has it and where it is")

- **Tabs** split the list by type - **Workstations**, **Servers & NAS**, **Virtual**, **Network**, **Power** (UPSs and PDUs), **Printers** and **Other** - each with a count. Your own [asset types](/admin/asset-types) are on their group's tab. **New** on a tab starts that kind of asset.
- **Filters**: location (the client, across every client), status and tags beside the search. **More filters** holds the RMM - online or offline, needing a reboot, patches waiting, failing checks, or not in it - the warranty, and **More columns**, which adds columns to the list - **Details** shows each device's own details, such as a switch's ports or an access point's Wi-Fi.
- Each row shows the device's type icon, name and description, its tags, type and operating system, make, model and serial number, IP address, who it's assigned to, its location and its status. A UPS whose battery is due for replacing soon, or overdue, has a badge by its model, and so does a date one of your own [asset types](/admin/asset-types#details) flags, such as a badge reader's last test.
- **Web**, **SSH** and **RDP** buttons beside an IP address open a connection to the device - the browser for Web, your SSH or remote desktop app for the others.
- The location and status can be changed right in the row, and who it's assigned to with the button beside their names - a shared device can be assigned to everyone who uses it. For several at once, tick them and use **Bulk Action > Edit**: who they're assigned to, their location, physical location and status in one window, each left as it is unless you pick something for it. The contact picked is assigned them as well as whoever has them already. The contact and location are there in one client's assets, as they're the client's.
- With an [RMM](/admin/rmm) or a [network platform](/admin/network-platforms) set up, a dot after a device's name says whether it's online, offline or overdue there, and a filter shows the ones in each state, the ones that need a reboot, have patches waiting or have checks failing, or the assets that aren't in it. **Bulk Action > Assign Signed-in Users** assigns each one with nobody assigned to the contact signed in to it - see [Who it's assigned to](/admin/rmm#assign).

![Workstations on the assets list, one of them shared by three people](doc-assets-assigned.webp "Assigned to: everyone who uses each device - the button beside them changes it")

To see every client's devices together, use **Across Clients > Assets** in the top bar.

## Add an asset

1. Open the client, go to **Assets** and click **New Asset**.
2. On **Details**, pick the **Type** (desktop, laptop, server, NAS, virtual machine, firewall, switch, access point, modem, UPS, PDU, printer and so on, and any of your own), give it a **Name** and **Status**, and fill in the **Make**, **Model**, **Serial number** and **Operating system** or **Firmware** - ITFlow says if the serial number is already on another asset, and which, and the type's own details (see [Details by type](#details-by-type)). Click the star to make it a favorite, which puts it on the client's overview.
3. On **Assignment**, pick its **Location**, **Where in the building** it is (a room, a cupboard), and who it's **Assigned to** - everyone who uses it, at a shared one such as the front-desk PC. Assigning it to someone from their contact page adds them, and it stays with the others. The **+** beside **Location** or **Assigned to** opens **New Location** or **New Contact** over the form for one the client doesn't have yet, and picks it once it's saved.
4. On **Network**, enter its **IPv4 address** (or switch on **DHCP**), **MAC address** - ITFlow says if another asset already has it, however it's written - and any NAT or IPv6 address. **Link** is the address you open it at, such as its management page. A **Client link** shows in the client portal.
5. On **Purchase**, pick the **Vendor**, the **Order / invoice reference**, and when it was **Purchased** and **Installed**, and when its **Warranty expires**. For a Dell, HP or Lenovo, the search button beside **Warranty expires** asks its maker and fills in the empty dates - see [Warranty lookup](/admin/warranty-lookup).
6. On **Credential**, add a username and password for it, which become a credential linked to it.
7. On **Notes**, add notes, and click **Add a photo** for a photo of it (see [Change a picture](/getting-started/account#picture)). After that, the notes are the **Quick notes** on its page, and Edit's tab is **Photo**.
8. Click **Create**.

![The New Asset window on its Details tab](doc-asset-form.webp "New Asset: Details, Assignment, Network, Purchase, Login and Notes")

The form only asks for what the type has. A virtual machine has no serial number or warranty, a mobile phone or tablet no network, a display no operating system, and only computers, phones, tablets and displays are assigned to someone - **Other** asks for everything. A virtual machine's **Purchase** is for the provider a hosted one is rented from, such as a VPS. A field the type doesn't ask for still shows if it already holds something, so nothing is lost when you change an asset's type. The examples in the fields change with the type, too.

**Copy**, in an asset's menu, starts a new asset from it - handy for a batch of identical laptops. It brings the details along, but not those that belong to the one device: an IMEI, phone number, extension, circuit ID or ISP account.

### Import assets {#import}

To bring in many at once, open the client's **Assets** and use **Import** in the New Asset menu with a CSV spreadsheet. The window shows what each row will do before anything goes in - see [Importing from a spreadsheet](/getting-started/importing). Only **Name** is needed, and an asset the client already has is found by its name. **Template** has every heading:

- Name, Description, Type, Status, Make, Model, Serial Number and Operating System
- Primary IP (or DHCP), Primary MAC and Network, and its Link, Second Link and Client Link
- Assigned To, Location, Physical Location and Vendor
- Order Reference, Purchase Date, Install Date and Warranty Expire
- Tags and Notes

Assigned To, Location, Vendor and Network are the client's own, by name - Assigned To by email too, and as many as use it, separated by commas, added to who it's assigned to already. A status that isn't one of yours yet is added. Any of the [details by type](#details-by-type) can follow, headed as the asset export heads them - `Ports`, `RAM (GB)`, `Capacity (VA)`, `Host` and so on, and your own types' details with their type, such as `Badge Reader: Door`. A virtual machine's Host can be a server further down the same file. Updating an asset changes its primary interface, and adds the file's details to the ones it has. A file exported from the assets list imports as it is.

> [!TIP]
> Hardware you sell on an invoice can become the client's assets straight from the invoice, with **Add to Assets**. See [Products and stock](/billing/products#hardware-becomes-client-assets).

## Details by type

Under **Details**, the form has a section of what only that kind of device has:

| Type | Its details |
|---|---|
| Laptop, desktop, server | CPU, RAM, storage |
| Virtual machine | The host it runs on - one of the client's servers or NAS units - vCPUs, RAM, storage |
| NAS | Drive bays, drives, raw and usable capacity, RAID, ports |
| Firewall/router | Ports, SFP ports |
| Switch | Ports, SFP ports, PoE budget, managed or not |
| Access point | Wi-Fi standard |
| Modem/ONT | Circuit ID, ISP account, ports |
| UPS | Capacity (VA), output (W), runtime, outlets, when the battery went in and when to replace it by |
| PDU | Basic, metered, monitored or switched, outlets, input |
| Printer | Colour or black and white, supplies |
| Phone | Extension |
| Mobile phone, tablet | Number, carrier, IMEI |
| Display | Size, resolution |
| Camera | Resolution |
| NVR/DVR | Channels, storage, ports |

![The New Asset window for a switch, with its ports, SFP ports, PoE budget and management](doc-asset-details.webp "A switch's details: give it its ports and its interfaces are made")

A type of your own has the details picked for it and details of its own, such as a badge reader's door or a vehicle's VIN - see [Asset types](/admin/asset-types#details).

A value a detail can't take - a word where a number goes, a date that doesn't exist - isn't kept, and the message after saving says which and why.

**Ports** and **SFP ports** make the device's network interfaces. Save a switch with 24 ports and 4 SFP ports and it gets the interfaces it doesn't have yet - ports 02 to 24 after its primary 01, then SFP 1 to 4 - carrying on from any ports it already has. A new count adds the ones missing; a lower one takes none away, and saving the asset again with the same counts adds nothing back. Wi-Fi, VLAN and other virtual interfaces don't count as ports, and neither does a management port such as mgmt0 or iDRAC. On an asset that has interfaces already, the form says how many it has now.

![The Network tab of the assets list with its Details column](doc-assets-network.webp "Details in the list: Wi-Fi standards, port counts, a modem's circuit ID")

## The asset's page

![A server's page with its Network, Hardware and Where & who cards and an Interfaces tab](doc-asset.webp "An asset's page: the device at a glance - here a server, with its CPU, RAM and the VMs it runs - with everything linked to it in tabs")

Along the top are the asset's photo or type icon, name, status, type, model and tags - the star beside the name makes it a favorite, which puts it on the client's overview, and takes it off again - with:

- **Web** (and **SSH** or **RDP**) to connect to it
- **New** - a ticket, recurring ticket, credential, interface, license, document, file or note for it
- **Link** - link a service, file or other record that already exists
- **Copy Details** - copies what a vendor's support case asks for as text, ready to paste: make and model, serial number, operating system, its details, IP and MAC address, warranty, when it was bought and installed, the site's address and its rack position. It's in the asset's quick look too.
- **Print** (the printer) - prints a [spec sheet](#spec-sheet)
- **Print Label** (the tag) - prints a [label](#labels) to stick on it
- **Edit**, and **⋮** for **Copy** and **Archive**

The cards show its **Network** details, its **Hardware** - model, serial, operating system or firmware, its details, warranty, when it was bought and installed, the vendor and order reference - and **Where & who**: its location - click it to open the location, or **Change** under it to move the asset - its rack position, and everyone it's assigned to with their email and phones - **Change** assigns it to someone else as well, or takes someone off. In a [rack holder](/documentation/racks#holders) it shows its slot and the holder; a holder that's an asset, such as a [multi-node server's chassis](/documentation/racks#chassis), has **Devices in it** too. **Quick notes** save as you click away.

![The Where & who card of a workstation three people share](doc-asset-assigned.webp "Where & who: its location, a link to it, and everyone it is assigned to, how to reach them - each with Change")

A device from your [RMM](/admin/rmm#on-the-asset) shows whether it's online beside its status, and has a card with who's signed in, what needs attention and its alerts - and **Take Control** along the top opens a remote session. A gateway, switch or access point from a [network platform](/admin/network-platforms#on-the-asset) shows whether it's online, how long it's been up and whether a firmware update is waiting, and what's plugged into it. With a network platform linked to the client, any asset it sees has a **Connection** card saying what it's plugged into - see [Where things plug in](/admin/network-platforms#where-things-plug-in).

A desk phone that reports to your [phone system](/admin/phone-systems#phones) has a card saying whether it's registered and its extension, and keeps its model, firmware and IP address up to date.

![A desk phone's asset with its phone system card, saying it's registered on extension 104](doc-asset-phone.webp "A phone that reports itself: registered, on Ext 104")

A server or NAS lists the virtual machines that run on it, under **Runs**, and a virtual machine links to its host. A UPS shows how long is left until its battery is to be replaced:

![A UPS's page, with its capacity, runtime and the battery due for replacing in 24 days](doc-asset-ups.webp "A UPS: its capacity, output, runtime and outlets, and when the battery went in and is due out")

The tabs list its **Interfaces**, **Credentials**, **Tickets**, **Recurring** tickets, **Licenses**, **Documents**, **Files**, **Services**, **Notes** and **History**.

### Linked assets {#linked}

Some devices are made of parts you look after on their own - a label printer and its cutter, a server and its disk shelf, a desk phone and its sidecar. Make each part its own asset, with its own serial number, warranty and history, so it can be swapped out or sent off for repair by itself, and link them.

**Link**, on the asset's **Linked assets** card, picks from the client's other assets, of any type. A link goes both ways - each asset shows the other - and an asset can be linked to as many as you need. Linking and unlinking go in both assets' **History**, so you can see later which cutter was on which printer, and when it was swapped.

Each linked asset shows its make and model, its status and, when it isn't at the same site, where it is. Its **⋮** menu moves one of them to the other's site - an asset never moves on its own - and **Unlink** takes the link off.

![The Linked assets card of a label printer, with a cutter at another site and its menu open](doc-asset-linked.webp "A printer's linked cutters: the spare is at the warehouse, so the menu offers to move either one")

The assets list shows what each asset is linked to under its name, and so does its quick look. An archived asset drops out of the links until it's restored. Linking needs permission to change assets; anyone who can see them sees the links.

### Print a spec sheet {#spec-sheet}

The printer button beside **Copy Details** - or your browser's own print - prints the asset as a one-page spec sheet, not the page as it looks on screen: its hardware, network, where it is and who has it, its interfaces, the devices in it, its licenses and services and its quick notes. Tape it inside the rack or keep it with the device.

![A printed spec sheet](doc-asset-spec-sheet.webp "A firewall's spec sheet, with the QR code that opens it in ITFlow")

The QR code in the corner opens the asset in ITFlow - scanning it still needs signing in. Credentials and license keys never print.

### Print labels {#labels}

The tag button beside the printer prints a label to stick on the device. For several, tick them on the assets list and choose **Bulk Action > Print Labels** - they print in the list's order. Anyone who can see the assets can print their labels.

![The Print Label window](doc-asset-labels.webp "Print Label: the sheet or label printer, the code, and where on a used sheet to start")

Each label has the asset's name and serial number, and your company's name, phone number and support email, and your logo if you want it - set on [Company details > Branding](/admin/settings#branding). In the window, pick:

- **Print on** - a Letter sheet of 30 (2⅝ × 1 in, such as Avery 5160), an A4 sheet of 21 (63.5 × 38.1 mm, such as Avery L7160), or a label printer: 57 × 32 mm (Dymo 30334) or 62 × 29 mm (Brother DK-1209), a label a page.
- **Code** - a **QR code** opens the asset in ITFlow when it's scanned with a phone's camera, which still needs signing in. A **Barcode** holds the asset's label code, such as ASSET-204: scanned into the search at the top of ITFlow, or the assets list's, it finds the asset - even an archived one - and opens it. **No code** prints the words alone.
- **Start at label** - on a sheet you've used some of, the first label left, counting across, then down.

**Print** opens the labels as a PDF in a new tab, to print from there. Print a sheet at **Actual size** (100%), not **Fit to page**, or the labels won't line up; for a label printer, pick its label size in the print window. ITFlow remembers what you picked, in your browser.

![Printed labels with a QR code and with a barcode](doc-asset-labels-printed.webp "Labels from a Letter sheet: with a QR code that opens the asset, and with a barcode that search finds")

The words are as large as the label allows, made smaller to fit, and a long name goes onto two lines.

## Network interfaces

An interface is one of a device's network ports or connections: a server's management port, a firewall's WAN port, port 12 on a switch. Each can have its own address on one of the client's networks, its VLANs, and what it's plugged into.

To add one, open the asset and click **New > Interface** (or **New Interface** on the Interfaces tab):

1. On **Details**, type its **Name or port** (eth0, Gi1/0/1, WAN), tick **Primary** if it's the device's main address, and set its **Type** and **VLANs**: **Access** and the one VLAN it's on, or **Trunk**, the VLANs it carries, and its **Native** (untagged) VLAN. The pickers offer the client's networks by their VLAN - Office LAN as 10, say - and you can type a VLAN that isn't one, a range like 100-199, or pick **All VLANs** for a trunk that carries everything.
2. On **Address**, pick its network and address. ITFlow checks the address is in the network, warns if another device has it, and can fill in the next free one.
3. On **Connected to**, pick the device and port it's plugged into - port 12 on the switch, say. The other end is linked too. Each port in the list shows its network and VLANs, and the one you pick fills in this interface's **Network** and **VLANs** where they're empty, with a line under it saying so - document a VLAN on one side, and the other side picks it up when you connect it, whichever you do first. What you've set already is kept, and the line says what the other end has instead. It works the other way too: where the other port has no network or VLANs, saving fills them in from this interface - a line under **Connected to** says what before you save, and the other device's **History** says it was filled in and from where. Either way, you set them on one side only. What the other port has already is never changed.
4. Click **Create**.

![The New Interface window](doc-interface-form.webp "A new interface: its port, type and VLANs - access or trunk - then its address and what it's plugged into")

### Port maps

Switches, firewalls, access points, modems, NAS units and NVRs show their interfaces as a **port map**: a grid of ports, coloured by whether each is connected, has an address, or is free, with the SFP cages on a row of their own. Click a port to see or change it. The list view beside it shows the same ports as a table.

A cable whose two ends can't both be right is amber on the port map, and in the list under what it's connected to - *Other end: VLAN 30 - this end: VLAN 20*. That's when both ends name their VLANs and share none, such as an access port on 20 facing one on 30, or a trunk that doesn't carry the other end's VLAN; or when both ends are on a network, different ones, and neither is a trunk. A trunk's native VLAN counts as one it carries. Open the end that's wrong and correct it.

![A switch's page with its port map](doc-switch.webp "A 24-port switch with two SFP cages: which ports are connected and which are free")

Tick interfaces on the **Interfaces** tab and use **Bulk Action** to **Edit** their network, VLANs and type at once, set them to DHCP, disconnect them or delete them.

To set up a whole switch at once, give it its **Ports** and **SFP ports** on the asset form (see [Details by type](#details-by-type)), or use **Add a Run of Ports** in the New Interface menu - ports 1 to 48, say. Interfaces can also be imported and exported with their VLANs and connections, and the bulk actions on the Interfaces tab set the network, VLANs or type for many ports, set them to DHCP, or disconnect them.

## Status, warranty and lifecycle

An asset's **Status** - Ready to Deploy, Deployed, Out for Repair, Lost, Stolen, Retired, and any others your admin adds - says where it is in its life. Lost, stolen and retired devices are left out of counts such as per-device billing.

Warranties coming up for renewal show on the client's overview, the dashboard and in [Reports](/finance/reports) (Asset Lifecycle and Renewals & Expirations).

To fill in the warranty and purchase dates of many Dells, HPs and Lenovos at once, tick them and choose **Bulk Action > Look Up Warranty** - ITFlow asks each one's maker by its serial number and fills in the dates that are empty. An admin sets it up first; see [Warranty lookup](/admin/warranty-lookup).

A UPS's **Replace battery by** date is watched the same way: its page says how long is left, the list shows a badge by its model as the date nears or passes, and agents are notified 45, 7 and 1 days before. So is any date one of your own [asset types](/admin/asset-types#details) flags as it nears.

## Archive and move

**Archive** (in the asset's menu, or **Bulk Action**) takes a device you no longer look after out of the lists, keeping its history. **Transfer to Client**, in Bulk Action, moves assets to another client - when a device moves between companies you both look after. Their interfaces and details go with them, apart from a virtual machine's host, which stays with the old client, and assets moved together stay [linked](#linked) to each other.
