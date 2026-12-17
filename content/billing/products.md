---
title: Products and stock
description: Your catalog of services and products - what each costs the client, what it costs you, how it's billed - and the stock you keep on the shelf.
where: Billing > Products
---

The catalog holds everything you sell, so quotes and invoices are quick to put together and every line is priced the same way:

- **Services** - labor, managed services, hosting, licenses you resell. Anything you don't keep on a shelf.
- **Products** - hardware and goods. A product can track its stock, and hardware can become one of the client's assets when you sell it.

![The products and services list](bill-products.webp "Products: the catalog, how each item is billed, stock, vendor, price and margin")

Along the top: how big the catalog is, what's billed on recurring invoices each month, what sold in the last 90 days and what's on the shelf. The tabs are **All**, **Services**, **Products**, **Hardware** (becomes a client asset when it is sold), **Recurring** (billed each month, quarter or year), **Stocked** and **Reorder** (stock at or under its reorder level, or out).

Tick items and use the bulk menu to set their category or archive them. **Archived** shows the ones you no longer sell.

## Add a service or product

1. Click **New Product or Service** - **New Service** on the Services tab, **New Product** on the product tabs - or pick one under its arrow. You can switch between the two at the top of the window.
2. On **Details**, give it a **Name** - what the client sees on the line - and a **Category**.
3. Set its **Price**, and its **Cost** - what it costs you. Only agents see the cost; it's how ITFlow works out your margin, and a quote line added from the item starts with it (see [Your cost and margin](/billing/quotes#cost)).
4. Pick its **Tax**. With **No tax**, its lines take the client's own rate when the client has one.
5. On **Billing**, under **Billed**, pick **One time**, or **Monthly**, **Quarterly** or **Yearly** for something billed again and again. For a recurring item, **Counted** can be **Per user**, **Per device** or **Per managed device** - the client's devices in your [RMM](/admin/rmm): on a recurring invoice the quantity then comes from the client's own count (see [Recurring invoices](/billing/recurring-invoices#bill-per-user-per-device-or-per-seat)). Switch on **Never discounted** for something a [percentage discount](/billing/invoices#percent) should leave alone - licensing you resell at cost, say.
6. Write the **Description** the client sees under the line on invoices and quotes, and add a **Picture**, if you like - click the box to add one and crop it to the product, or paste a link to it or to the product's page. A quote line added from the item shows a copy (see [Pictures](/billing/quotes#pictures)).
7. On **Ordering**, add a **Code** (your SKU), the **Vendor** you buy it from, the **Vendor part number** you order it as, and any **Notes** for agents - lead time, where to order it, what to check before quoting.
8. Click **Create**.

![The New Product or Service window](bill-product-form.webp "New Product or Service: what it is and what it costs - how it's billed, where it comes from and the asset it becomes are on their own tabs")

For a product, **Ordering** also has **Track stock**, the reorder level and where it's kept, and an **Asset** tab has **Client asset** (see below).

To add many at once, use **New > Import** with a CSV spreadsheet. See [Importing from a spreadsheet](/getting-started/importing).

> [!TIP]
> To put something from the catalog on a quote or invoice, start typing its name or code in the **Add a line** box and pick it. It goes on as a line with its price, description, tax and billing - click any of them on the line to change it. See [Add and change the lines](/billing/invoices#add-and-change-the-lines).

## The product's page

Click an item for its page.

![A stocked product's page](bill-product.webp "A product's page: price and margin, what it sold, what's on recurring, and its stock")

- Along the top: its **Price** and margin, what it **Sold** in the last 12 months, what's billed for it **On recurring** invoices, and how many are **On the shelf**.
- **Pricing**, **Ordering** (vendor, part number, code) and, for products, **Stock** and **Client asset**.
- **Notes** for agents - type in them and they save as you click away. **Edit** leaves the notes to this card.
- The tabs list its **Stock** moves, the **Invoices** and open **Quotes** it's on, the **Assets** it became, the **Recurring** invoices billing it, its earlier **Prices**, and its **History**.

**Edit** changes it, and **⋮** has **Copy** and **Archive**. Archiving it takes it out of the catalog; lines it's already on aren't touched.

## Keep track of stock

Switch on **Track stock** for products you keep on the shelf - spare access points, UPSs, cables. Then invoicing one - or billing a [part used on a ticket](/service-desk/working-a-ticket#parts) - takes it off the shelf, and it can't be sold past what's there. Products without it are ordered as needed, and invoicing them doesn't touch stock.

Set **Reorder at** and how many to **Order**, and agents are told when stock gets down to that level. It's listed under the **Reorder** tab, with its vendor and part number, ready to order. To buy more, click **Order More** on the product's page, or add everything that's low from [To Order](/billing/purchase-orders#to-order) - a purchase order's delivery is received straight onto the shelf.

Stock changes three ways, from **Receive** on the product's page or the buttons on its **Stock** card:

| | When |
|---|---|
| **Receive** | It came in. Say how many and the **Unit cost**, and link it to the expense you bought it on. **Make this the product's cost** updates the cost margins are worked out from. |
| **Count** | You counted the shelf. Type what's there and ITFlow records the difference. |
| **Write off** | It's gone without being sold: **Damaged**, **Lost or stolen**, **Used by us**, **Sent back to the vendor** or **Other**. |

![The Stock window, receiving stock](bill-stock.webp "Stock: receive what came in, count what's there, or write off what's gone")

Every move is kept on the product's **Stock** tab, with who made it and why.

### Count everything at once

For a year-end or quarterly count, use **New > Count Stock**. It lists every stocked product with what ITFlow thinks is there. Type what's on the shelf - leave one blank to skip it - add a note for every move, such as "year end count", and click **Save Count**. Pick a location to count one shelf or van at a time. **Count Sheet** prints the list, to count on paper first.

![Count Stock](bill-count.webp "Count Stock: type what's on the shelf, and the differences are recorded")

## Hardware becomes client assets {#hardware-becomes-client-assets}

For hardware the client keeps - a laptop, a switch, a firewall - pick an asset type under **Client asset**, on the product's **Asset** tab, with its **Make**, **Model** and **Warranty**.

When it's on an invoice, the invoice gets a **Hardware** card with **Add to Assets**. That adds each one to the client's assets with its serial number, this make and model, and the warranty counted from the invoice date - so the asset list stays complete without typing it twice.

![The Add to Assets window, adding two access points from an invoice](bill-add-assets.webp "Add to Assets: each unit sold becomes an asset, with its serial number and who uses it")

Set the **Status** and **Location** for all of them, then for each one pick **New asset** (or an asset that's already there), and type its name, serial number and who uses it. Pressing <kbd>Enter</kbd> in a serial moves to the next one, which suits a barcode scanner. Take a row out to leave it for later - the card shows how many are still to add.

## Change prices

When a price goes up or down, change it on the product. Lines already on documents keep their price, so ITFlow helps you bring them in line: **New > Update Prices** lists the catalog lines on recurring invoices, draft invoices and draft quotes whose price isn't the product's price now.

![Update Prices](bill-reprice.webp "Update Prices: lines still at an old price, with what each change is worth a month")

- Lines still at one of the product's old prices are ticked for you.
- A price it never had looks agreed with the client, so it's left alone unless you tick it.
- Invoices already sent, and quotes out with clients, keep their prices.

Change the **New price** if you need to - **Catalog Price** puts the product's price back - see what each change is worth a month, and click **Update Prices**.
