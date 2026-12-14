---
title: Knowledge Base
description: How-tos, fixes and policies written once for every client, shared in their client portal or on a public help center, offered on tickets, with reviews, readers' feedback and versions to keep them right.
where: Main menu > Knowledge Base
---

The Knowledge Base is for what your team explains again and again - setting up email on a phone, the printer that shows offline, what to do with a phishing email. You write each one once, as an article, and it's there for every client. Share the ones your clients can use, and they read them in their client portal - or on a public help center that anyone can open.

A client's own documentation still goes in their [Files and documents](/documentation/files-and-documents). The Knowledge Base is for what isn't any one client's.

![The Knowledge Base list](sd-kb-list.webp "The Knowledge Base: each article with its category, tags, when it changed and when it's next reviewed")

## Write an article

1. Open **Knowledge Base** in the main menu and click **New Article**.
2. Give it a **Title**, and a **Summary** - one line on what it helps with. The summary shows under the title in the list and in search.
3. Pick a **Category**, add **Tags** if you like, and choose how often it's reviewed under **Review**.
4. Under **Who can read it**, choose who it's for - see [Share an article](#share). New articles start at **Agents only**.
5. Write the article in the editor. Headings, lists, tables, links and pictures all work - paste a screenshot straight in. To write it in Markdown instead, see [Write it in Markdown](#markdown).
6. Leave **Published** on if it's finished, or turn it off to keep it as a draft.
7. Click **Create**.

A draft is marked **Draft** until it's published. Publish one from its page, or from its **⋮** menu in the list.

![Writing an article](sd-kb-edit.webp "Editing an article: its title, summary, category, tags and review, with the editor below")

### Write it in Markdown {#markdown}

An article can be written in Markdown, the plain-text formatting used on GitHub and in many notes apps, just as a document can. Pick **Markdown** above the editor in **New Article** or **Edit**. It has the same toolbar, **Write** and **Preview**, and switching between **Rich Text** and **Markdown** brings what's written across either way - see [Write it in Markdown](/documentation/files-and-documents#markdown) for documents, which works the same. **New Article** starts in whichever of the two you picked last.

A Markdown article shows the same as any other everywhere it's read: its page, the client portal, the public help center, a ticket reply and its PDF. The line under its title says **Markdown**. Its versions keep the Markdown, so restoring one brings back the way it was written then.

### Import Markdown files {#import-markdown}

1. Use the arrow beside **New Article** and pick **Import Markdown Files**.
2. Choose the `.md` files - up to 50 at a time - and the **Category** they go in.
3. Click **Import**.

Each file becomes an article written in Markdown, as a draft for **Agents only** - read it through and choose who can read it before you publish it. It's named by the heading the file starts with (or the `title` in its front matter), and that heading is taken off the top, as the title shows above it. A file with neither is named by its file name. Pictures the file points to on your computer aren't brought in. One file opens on its new article, several on **Drafts**.

## Find an article

The list searches titles, summaries, the words in the articles and their tags. Narrow it with **Any category**, **Any tag** and **Any audience**, or pick a view along the top:

- **All** - every article that isn't archived
- **Published** - the finished ones
- **Drafts** - the ones still being written
- **Review due** - the ones due for a read-through (see below)
- **Needs a look** - the ones readers said didn't help, that nobody has dealt with yet - see [What readers think](#readers)

**Archived**, the box button beside the filters, switches to the archived articles - kept, but out of the way.

The **Readers** column shows how many times each article was read by your clients, and the share of them who said it helped. Click its heading to put the most read first.

Search everywhere in the top bar finds articles too, in their own **Knowledge Base** group, and the full results page also looks through the words inside them.

Tick articles in the list to change several at once: **Set Category**, **Publish**, **Make Drafts**, **Archive**, **Restore** or **Delete**. After **Archive** - here or on an article - **Undo** on the message puts them back.

## Read an article

Click an article's title to open it. Along the top are **Edit**, **Publish** for a draft, **Review with AI** when AI is set up, **Export**, and the **⋮** menu with the article's links to copy - see [Copy an article's link](#copy-link) - then **Make Draft**, **Mark Reviewed**, **Copy**, **Archive** and **Delete**. Its files are under it. **Export** has **PDF**, **Markdown (.md)** and **Print**. The PDF puts your logo and company details at the top and page numbers at the foot, with the article's headings as bookmarks. The Markdown file has the article's title on top, then what it says - as written for a Markdown article, made Markdown for one in rich text. The column on the right shows its category, who can read it, whether it's published, when it's next reviewed and its earlier versions. A long article - three headings or more - also has its **Contents** there, to jump to a section.

![An article](sd-kb-article.webp "An article: the content, with its category, review and versions beside it")

### Versions

Every edit keeps what the article said before. Click a version under **Versions** to read it, and **Restore This Version** to put it back - what the article says now is kept as a version in turn.

### Files {#files}

Files go with an article - a script, a form, a vendor's setup guide. Under the article, choose them in **Files** and click **Add**. An article can have up to 20, of the same kinds the client [Files](/documentation/files-and-documents) take.

![An article's files](sd-kb-files.webp "Files: what goes with the article, to open or download")

Whoever can read the article can download them - your team here, and the readers it's shared with in the client portal or on the public help center. Click a file's name to open it, or the download button to save it. The bin takes one off. **Copy** copies them with the article.

### Keeping articles up to date

**Review** says how often an article should be read through to check it's still right: **Every 3 months**, **Every 6 months**, **Every year** or **Every 2 years** - or **Never**. New articles start at **Every year**.

Once that long has passed since the article was written, edited or last reviewed, it's marked **Review due**, and it shows in the **Review due** view. Read it through, fix anything that's changed, and either save your edit or click **Mark Reviewed**. Drafts and archived articles aren't reviewed.

The number beside **Knowledge Base** in the main menu counts the articles due for review and the ones readers said didn't help.

### Review with AI {#ai-review}

With AI set up, **Review with AI** reads an article as a senior engineer would and says whether it **Looks good**, **Needs work** or is **Out of date** - what's unclear, missing or risky to follow, and what's old. For an article clients or anyone can read, it also points out anything about one client - a name, a person, a server - that shouldn't be in it, and steps written for a technician rather than for them.

![Review with AI on an article](sd-kb-review.webp "Review with AI: what to fix or check, the most important first, and a summary to use")

It suggests a summary too - **Use as Its Summary** saves it. **Mark Reviewed** is there when the article is reviewed on a schedule. Passwords and keys in the article aren't sent. See [Using AI](/getting-started/ai).

### Copy an article

**Copy** makes a new draft from an article, with its pictures, its tags and who can read it - to start a similar one without rewriting it.

## Share an article {#share}

**Who can read it**, in an article's window, says who it's for:

- **Agents only** - your team, here in ITFlow. Every new article starts here.
- **Clients** - your clients' contacts, in their client portal under **Help**. Then say which clients:
  - **All clients** - every client
  - **Clients tagged** - every client with any of the client tags you pick, such as **Managed**. A client given the tag later can read it too, and one whose tag is taken off no longer can.
  - **Clients** - some clients by name

  Tags and names can be picked together: a client that matches either can read it.
- **Anyone** - every client's portal, and the [public help center](#help-center) while it's on.

![Who can read it](sd-kb-share.webp "Who can read it: an article for every client tagged Managed")

Only published articles are shown outside ITFlow. A draft or an archived article stays with your team, whoever it's set for.

The list's **Who can read it** column shows each article's, and **Any audience** filters by it. On an article's page, the right-hand column says who can read it and where they find it.

> [!WARNING]
> Keep anything about one client - names, addresses, passwords - out of an article you share.

### Copy an article's link {#copy-link}

To send an article to someone, or link to it from another article, use the **⋮** menu on its page or beside it in the list. It has the links that suit who can read it:

- **Copy Public Link** - for an article for **Anyone**: its page on the [public help center](#help-center), which anyone can open without signing in.
- **Copy Portal Link** - for an article for **Clients** or **Anyone**: its page in the client portal, where a contact signs in to read it.
- **Copy Link** - for an article for **Agents only**: its page here, for your team.

A link that won't open yet stays in the menu, greyed out, with the reason under it - **Publish it first** for a draft, or **The public help center is off**. An archived article has none. Anyone on your team who can read articles has these, including those who can't edit them.

### What clients see {#portal}

Once a client has an article to read, their contacts see **Help** in the client portal's top bar. It lists the articles shared with their company, newest first, with a search box and the categories down the left - **All** to start with, each with how many articles it has. On a phone the categories are one **Category** list under the search box, saying which is open. Each article reads as it does here, with its **Contents** beside a long one, and has **Print**, **Still Stuck? Ask Us**, which starts a ticket about it, its files to download, and **Was this helpful?** under it - see [What readers think](#readers). Every contact with portal access can read them, whatever their roles.

![Help in the client portal](portal-help.webp "Help in the client portal: the articles shared with this client")

To see what one contact sees, use **View portal as them** on their page - see [What clients see](/portal/overview).

### The public help center {#help-center}

Articles for **Anyone** can also go on a public help center: a page of its own, with your logo, that anyone with the link can read without signing in. Put it on your website, or in your email signature. It has the same categories and search as the portal - every category down the left, however many you have, and one list on a phone - and a long article has its **Contents** beside it there too.

![The public help center](sd-kb-help-center.webp "The public help center: every category down the left")

It's light or dark as the reader's own device is set. The button beside **Sign In** switches it, and their choice stays on that browser - shared with the client portal, so a contact who picked dark there sees the help center dark too. Picking what their device is set to goes back to following it.

![The public help center in dark mode](sd-kb-help-center-dark.webp "In dark mode, as the reader's device is set or as they picked")

![The public help center on a phone](sd-kb-help-center-phone.webp "On a phone, the categories are one list under the search box")

It's off to start with. An admin switches it on with **Public help center**, under the Knowledge Base in [Admin > Settings > Modules](/admin/settings#modules), which also has its link to copy. While it's on:

- the client portal's sign-in page links to it, as **Help center**
- an article for anyone shows its own public link on its page, and **Copy Public Link** in its **⋮** menu, to copy and send

While it's off, its link says there's nothing there, and articles for anyone are only in your clients' portals.

#### In search results {#help-center-search}

To start with, search engines are asked not to list the help center. For a help center that brings people to you, switch on **Let search engines list it**, under **Public help center**: Google and the others can then find its articles and show them in their results, with each article's summary under its title. A search on the help center is never listed, and search engines can't reach any other part of ITFlow either way.

Search engines find the help center through a link to it, such as one on your website. With [Google Search Console](https://search.google.com/search-console), you can give Google its link yourself.

## On tickets {#tickets}

### Send an article in a reply

On a ticket's reply toolbar, the book - **Knowledge Base** - opens the published articles that look like they answer the ticket, going by its subject and what was asked. The number beside it is how many there are. Type in the search box to find any other article.

![The Knowledge Base picker over a ticket's reply box](sd-kb-picker.webp "Knowledge Base on a ticket: an article that might help, how the client could read it, and Link and Insert")

Each article says how the ticket's client could read it - on the **Public help center**, **In their portal**, or not at all (**Agents only**, or **Not shared with them**):

- **Link** puts a link to the article in your reply where the cursor is - to the public help center while it's on and the article is for anyone, otherwise to their portal, where they sign in to read it. It's only there when the client can read the article.
- **Insert** puts what the article says in your reply, pictures and all - for an article they can't read, or when the steps are better in the reply itself. Read it through for this ticket before you send it.

Click an article's title to read it first, in its quick look - the list stays open behind it, ready for **Link** or **Insert**.

To keep an article with the ticket it helps with, link it on the ticket's **Linked** card - **Articles** has the ones linked, each saying how the client could read it. Click one to read it in its quick look, with **Copy Link** to send it. See [Linked records](/service-desk/working-a-ticket#linked-records).

### Write up a ticket {#write-up}

A solved ticket often makes a good article. In the ticket's **⋮** menu, click **Write Up for the Knowledge Base**. It opens a new article, as a draft for **Agents only**:

- With AI set up, AI writes it from the ticket as a how-to for any client - symptoms, cause and the steps that put it right - leaving out the client, its people, and the names and addresses of its systems. Passwords and keys are always left out. See [Using AI](/getting-started/ai).
- Without AI, it starts with the ticket's subject and what was asked, for you to write the steps.

When you last wrote an article in Markdown, the write-up opens in Markdown too, and AI's draft comes in as Markdown.

Read it through, change what you like, and click **Create Article**. The ticket's history says it was written up. Share it once you're happy with it.

> [!TIP]
> **Write Up as a Document**, in the same menu, is for a how-to about one client's own systems. It goes in their documents instead.

### When clients raise a ticket {#raise}

In the client portal, as a contact types a new ticket's subject, the Help articles that might answer it show under it. Each opens in a new tab, so the ticket they're writing stays put. Only the articles shared with their company are offered.

![Help offered as a client types a subject](portal-help-suggest.webp "A new ticket in the portal: an article that might help, as the subject is typed")

## What readers think {#readers}

### Was this helpful?

Under each article in the client portal and on the public help center, readers are asked **Was this helpful?** **Yes** thanks them. **No** asks what they were looking for, and in the portal offers a ticket instead.

![Was this helpful? under an article in the portal](portal-help-feedback.webp "Was this helpful? under a Help article")

A contact has one answer an article - if they answer again, it replaces the first. On the public help center it's one answer a visit.

Each article also counts how many times it was read in the portal and on the help center, once a visit. **View portal as them** doesn't count, and nor does reading it here.

### Deal with feedback {#feedback}

On an article's page, the right-hand column says how many times it was read and how many said it helped. Below it, **Feedback** lists what readers said didn't help: what they were looking for, who said it - the contact and their client, or someone on the public help center - and when.

![Feedback on an article](sd-kb-feedback.webp "Feedback: what readers said didn't help, each with Dealt with")

Fix the article if it needs it, then click **Dealt With**. It stays on the list, faded, with who dealt with it, and the article leaves **Needs a look**. With more than one, the ✓✓ button at the top deals with them all.

### Searches that found nothing {#not-found}

**Not Found**, at the top of the Knowledge Base list, shows what readers searched Help and the public help center for in the last 90 days and didn't find - where, and how many times. It's only there when there's something on it.

![The Not found list](sd-kb-not-found.webp "Not found: what readers searched for, where, and how many times")

Each one is an article to write, or words to add to one that's there:

- **Write an Article** starts a new one with the words they searched for as its title.
- The **×** takes a search off the list, and **Clear the List** all of them. A search made again comes back.

## Start from the starter articles {#starter}

[Starter content](/admin/maintenance#starter-content) has a **Knowledge Base Articles** pack: 29 how-tos and fixes for your clients' staff - passwords and MFA, phishing, Outlook, OneDrive, the VPN, printers, Teams, Wi-Fi, and new starters and leavers. Each comes under its category with tags, and is reviewed once a year.

They arrive as drafts only your team can see, each ending with how to reach you, taken from your [Company details](/admin/settings#company-details). Read each one, make it say what your clients use - the name of your VPN, the printers they have - and publish it to the clients it suits. Add the **Categories** and **Tags** packs first: they bring the Knowledge Base categories and article tags the articles are filed under.

## Start from a client's document

A how-to written for one client can often help everyone. On the document's page, open the **⋮** menu and click **Copy to Knowledge Base**. It becomes a draft article, pictures and all - in Markdown when the document is written in Markdown. Take out anything that's only about that client - names, addresses, passwords - before you publish it.

## Categories and tags

Admins set up the categories in **Admin > Lists > Categories > Knowledge Base**, each with an icon and a colour. An article's icon in the list is its category's. The tags are in **Admin > Lists > Tags**, as **Article** tags. Both are also in the menu beside **New Article**. See [Categories and tags](/admin/categories-and-tags).

Admins can also add a category or a tag straight from an article's form.

## Who can use it

Reading the Knowledge Base takes **Support** in an agent's role. Writing and changing articles takes **Edit**, and deleting them **Full**. See [Roles and permissions](/admin/roles).

> [!NOTE]
> The Knowledge Base can be switched off in [Admin > Settings > Modules](/admin/settings#modules). Its articles are kept, and they're all there again when it's switched back on. While it's off, clients don't see **Help** in their portal, and the public help center is closed.
