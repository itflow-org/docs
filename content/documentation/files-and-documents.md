---
title: Files and documents
description: A client's written documentation and uploaded files in folders - runbooks, procedures, diagrams, contracts - with versions, reviews and templates, written in the editor or in Markdown.
where: Clients > a client > Files
---

**Files** holds two kinds of thing, side by side in the same folders:

- **Documents** - pages written in ITFlow: runbooks, procedures, how-tos, onboarding checklists. They're searchable, have versions, can be shared and shown in the client portal.
- **Uploads** - files you upload: PDFs, diagrams, photos, spreadsheets, signed contracts.

## Find your way around

![A client's Files in grid view, with folders, a diagram and documents](doc-files-grid.webp "Files in grid view: folders on the left, a preview of each file and document")

- **Folders** are down the left, with how many items each holds. The buttons above them expand or collapse the tree. **New Folder**, in the menu beside **Upload**, adds one to the folder you're in; a folder's own **⋮** has **New Folder Inside**, **Rename or Move** and **Delete**.
- The tabs show **All**, **Documents** or **Uploads**. A **Review due** tab appears when documents are due a review.
- **Search all folders** searches every folder at once - names and the text of documents - and shows where each result lives.
- The list and grid buttons switch views. The grid shows real previews: image thumbnails, the first page of a PDF, the start of a document. Click one to open the previewer, and use the arrow keys to move between files.
- Markers show which items are shared by link and which are visible in the client portal.

To upload, drag files or folders from your computer onto the list - they go into the folder you're in - or onto a folder on the left to put them there. Or click **Upload**.

![A client's Files in list view](doc-files.webp "List view: each item's type, size, when it changed and what it's linked to")

Tick items and use **Bulk Action** to move, tag, archive, restore or delete them together, or **Download as Zip** to get them in one go.

To rename something in the list view, point at it and click the pencil beside its name. Type the new name and press <kbd>Enter</kbd>, or <kbd>Esc</kbd> to leave it. For a file, the name is picked out without its extension, so you can type straight over it.

### Download a folder {#zip}

The **⋮** beside the folder's path has **Download as Zip**: everything in the folder and the folders under it, in the same folders. At the top level it's **Download everything as zip**. Documents go in as web pages, which open in any browser. Archived items are left out, and one zip can hold up to 2 GB.

## Move things between folders {#move}

Drag things onto a folder to move them. The folder lights up when it can take what you're dragging.

![Two ticked files dragged onto a folder](doc-files-move.webp "Two ticked files dragged onto Diagrams, which lights up to take them")

- **A file or document** - drag it onto a folder on the left. Tick several first and drag one of them to move them all.
- **A folder** - drag it onto another folder to put it inside, with everything in it, or onto **Top level** to bring it out. A folder can't go inside one of its own folders.
- **A folder inside a closed one** - hold what you're dragging over the closed folder for a moment and it opens.
- **Up a level** - the path above the list takes a drop too. Drag onto **Top level** or a folder in the path.

Each move goes in the audit log, and the message after it has [Undo](/getting-started/lists#undo) to put things back where they were. On a phone or tablet, use **Move** in an item's **⋮** menu, **Move** in **Bulk Action** for the ticked ones, or **Rename or Move** in a folder's. Files and documents move in the same **Move** window, one or many - pick the folder, or **Top level**.

## Upload files

1. Open the folder to put them in and click **Upload**.
2. Drop files onto the box, or click it to choose them. The window lists them and checks their size before anything is sent, and tells you about any it skipped.
3. Pick the **Folder** and add a description if you like.
4. Click **Upload**.

![The Upload window](doc-upload.webp "Upload: drop files in, pick the folder, and upload")

A `.md` file you upload becomes a document you can edit, with the pictures you upload with it - see [Markdown files](#import-markdown).

A file a client sent with a ticket can go in too - **Save to Files** beside it on the ticket. See [Save to Files](/service-desk/working-a-ticket#save-to-files).

### Upload a folder {#upload-folder}

To upload a whole folder with the folders inside it, click **Choose a folder** in the **Upload** window, or drop the folder onto the box or onto the list. The folders are made inside the folder you pick, each file goes into its own, and files go into folders that are already there when the names match. Files your computer keeps beside your own, such as `.DS_Store` and `Thumbs.db`, are left out.

A folder goes up 20 files at a time, so it can be bigger than an upload of files - up to 1,000 files and 2 GB. The window counts them as they go, and says at the end how many went up and which were skipped. The `.md` files in it become documents, in their folders, with the pictures in the folder that they use.

Click a file to open its quick look: a preview, its folder, who uploaded it and when, the ticket it was saved from, whether it's shared, and what it's linked to.

Click a document to open its page. **Quick Look** in its row's **⋮** menu - and the view button beside a document on an asset or contact - shows it in a window instead: what it says, laid out as on its page, with its folder, template and review above it and what it's linked to as a count of each kind, which opens to the list. **Open Document**, **Edit**, **Share** and **Export** are along the bottom.

## Write a document

1. In **Files**, use the arrow beside **Upload** and pick **New Document**.
2. Give it a **Name** and a summary, pick its folder, and write it in the editor. The editor shows it as it will read on its page, headings and tables included, and its toolbar has what a document is made of: headings, bold, italic, struck text and colour, links, lists, quotes, code blocks, tables and lines. Pictures can be pasted or dropped in. To write it in Markdown instead, see [Write it in Markdown](#markdown).
3. Click **Create**.

With AI set up, **Draft it with AI** writes a first draft from what you say it's for, using what ITFlow knows about the client. See [Using AI](/getting-started/ai).

**Edit**, on the document's page, opens it on a page of its own: the name, summary, tags and client portal switch along the top, and the editor filling the rest of the window. Long documents scroll inside the editor, so its toolbar stays in view. **Save** - or **Ctrl+S** - keeps what it said before as a version and goes back to the document. **Cancel** goes back without saving, and leaving with changes not saved asks first.

### Write it in Markdown {#markdown}

A document can be written in Markdown, the plain-text formatting used on GitHub and in many notes apps, instead of the editor. Pick **Markdown** above the editor in **New Document** or **Edit**. **New Document** starts in whichever of the two you picked last.

![Editing a document written in Markdown](doc-markdown.webp "Writing in Markdown, with its toolbar: headings, lists, a table, a checklist and a quote, as plain text")

- Write in the box. The toolbar above it does what the editor's toolbar does - headings, bold, italic, struck text, links, lists, checklists, quotes, code, tables, lines and pictures - to what you've picked, or where the cursor is. Click a button again to take it off. **Ctrl+B**, **Ctrl+I** and **Ctrl+K** (a link) work too.
- **Enter** in a list, checklist or quote starts the next item. **Enter** on an empty item ends the list.
- The **?** at the end of the toolbar shows how each is written in Markdown, for typing it yourself.
- **Preview** shows the document as it will look. **Write** goes back to the box.
- Paste or drop a picture into the box, or use the picture button, to add it. It shows in the box as `![Pasted image 1](pasted:1)` until you save, and is then kept with the document, as a pasted picture is in the editor.
- **Rich text** switches it to the editor, and **Markdown** switches it back. What is already written comes over, either way. Colours, underlining, a table with merged cells or a picture with a set size have no Markdown of their own - they come over as HTML in the Markdown, and still show as they did. Alignment and indents don't come over. Switching to Markdown says when either happened.

![The same document in Preview](doc-markdown-preview.webp "Preview: how the Markdown will look, with the table, checklist and quote")

The document shows the same way everywhere a document does: its page, its quick look, the client portal, shared links and its PDF. The line under its name says **Written in Markdown**. Saving keeps what it said before as a version, and restoring a version brings back the way it was written then.

Markdown copied from somewhere else - GitHub, VS Code, Obsidian, an AI chat - and pasted into the editor goes in as formatting. To paste it as it is, use **Ctrl+Shift+V**. A few lines that only start with a dash, or a script with `#` comments, go in as they are.

### Markdown files {#import-markdown}

A `.md` file you upload becomes a document written in Markdown, in the folder it goes into, that you can edit. Upload it as any file - with **Upload**, or by dropping it onto the list. The **Upload** window says which files become documents.

![The Upload window with Markdown files](doc-markdown-upload.webp "Upload: a .md file and a zip of Markdown pages become documents, with their pictures")

- It's named by the heading the file starts with (or the `title` in its front matter), and that heading is taken off the top, as the document's name shows above it. A file with neither is named by its file name.
- **Its pictures come too**, when you upload them with it - pick them together, or upload the folder they're in. Each one goes into the document, as a pasted picture does. They're found where the file's links say, such as `images/rack.png`, or by their name. A picture no file uses uploads as a file, and pictures on the web stay where they are.
- **A zip of Markdown pages** - an export from Notion, Obsidian, Confluence or a wiki - is opened in the **Upload** window and brought in as the folder in it: each page a document in its folder, with its pictures, and its other files, such as PDFs, uploaded into those folders. A zip whose pages aren't in one folder goes into a folder named after it. Notion's exports add a long ID to each page and folder name, which is taken off. A zip with no Markdown in it uploads as a zip.
- When it's done, ITFlow says which pictures a file uses that weren't uploaded with it, to paste into the document in the editor. One file on its own opens on its new document.
- To upload `.md` files as they are, turn on **Keep them as files** - a zip then uploads as a zip too.

A `.md` uploaded before this, or kept as a file, shows as it reads in its preview and quick look. To make it a document, pick **Make It a Document** in its **⋮** menu or its quick look. The pictures it uses that are in the client's files are copied into it and also stay where they are. The file is replaced by the document, which takes over what it was linked to - **Export > Markdown (.md)** on the document downloads a `.md` again.

### Start from a template

Your admin can keep **document templates** - a network overview, a backup runbook, a new starter checklist - that fill themselves in from the client. Click **New Document** and pick one under **Start from a template**:

1. Pick the template. The editor steps aside - the template brings what the document says.
2. ITFlow shows what it fills in from the client - their name, sites, contacts, and tables of their networks, servers, domains, licenses and the rest, as they are now - and the **Site** to use.
3. Answer what it **asks for**, such as the internet provider or the firewall model. Leave one blank to fill in later.
4. Change the **Name** or **Summary** if you like - they're the template's otherwise - pick the folder and tags, and click **Create**.

![New Document started from a template, with what it fills in and what it asks for](doc-from-template.webp "New Document from a template: it fills in the client's records and asks for the rest")

Pick **- None - write it yourself -** to go back to writing it.

When a template is required for the client - every managed client should have a network overview, say - Files lists the documents it should have across the top, each a click from making it. See [Document templates](/admin/document-templates).

## The document's page

![A document's page with its contents and the records linked to it](doc-document.webp "A document: what it says, and what it's linked to")

Along the top: **Edit**, **Share**, **Export** - **PDF**, **Markdown (.md)** and **Print** - and the **⋮** menu with **Rename**, **Move**, **Copy**, **Link**, **Show in client portal** (or **Hide from client portal**), **Copy to Knowledge Base**, **Archive** and **Delete**. **Copy to Knowledge Base** makes a draft [Knowledge Base](/service-desk/knowledge-base) article from it, for every client. **Markdown** downloads it as a `.md` file, with its name as the heading on top - a document written in the editor is turned into Markdown for it. **PDF** puts your logo and company details at the top, the client and the document's name at the top of each later page and page numbers at the foot, with its headings as bookmarks beside it.

- **Contents** - a document with three headings or more has a list of them beside it. Click one to jump to it. It has the same list in the client portal and on a shared link.
- **Linked** lists the assets, contacts, locations, licenses, vendors, services and files the document is about. Use **Link** to add more. A document linked to an asset shows on the asset's page, and so on.
- **Versions** keeps every earlier version. View one, restore it (the current one is kept as a version too), or delete it. See [What an edit changed](#changes).
- **Show in client portal** lets the client's technical contacts read it in the portal - for how-tos written for them. It happens straight away, with [Undo](/getting-started/lists#undo) on the message; **Hide from client portal** takes it out again.

### Copy a document {#copy}

**Copy** makes a copy for the same client - give it a new name and pick its folder - or for another client, the same runbook for a new site, say. A copy for another client goes in the top level of their files. The copy has the content, summary, tags and pictures, and is reviewed as often as the original. It isn't in the client portal or linked to anything, and starts with no versions.

### Favorites {#favorite}

The star beside a document's name makes it a favorite, which puts it on the client's [overview](/clients/overview), under **Favorites**, with their favorite assets, licenses and logins - for the network overview or the runbook you open on every call. A favorite's star is yellow, on its page and in **Files** - click it again to take it off.

### What an edit changed {#changes}

The arrows beside a version in **Versions** - and beside **Now**, for the last edit - show what that edit changed, against the version before it. Lines taken out are red and lines put in are green. In a line that changed, the words that changed are marked. Lines that stayed the same are folded away, apart from a couple either side of each change. A change of name shows at the top. Formatting changes alone, such as bold or a colour, aren't shown, and a picture shows as **[Picture]**. **What Changed** in a version's window opens the same view.

![What changed in an edit: a line taken out, a line put in, a line changed with its changed words marked](doc-changes.webp "What changed: taken out in red, put in in green, the changed words marked")

### Reviews

A document can be reviewed on a schedule - every 6 months, say. Its page then says **Review due**, or when the next review is and who last reviewed it, with **Mark Reviewed**. Editing a document counts as reviewing it. The client's overview counts documents due a review, and Files has a **Review due** tab.

A document made from a template is reviewed as often as the template says. To change that for one document, or to review a document that isn't from a template, click **How Often** beside its review and pick **Every 3 months**, **Every 6 months**, **Every year** or **Every 2 years** - or **Never**. **As its template says** puts it back. Changing it doesn't count as reviewing it.

![How often a document is reviewed](doc-review.webp "How often: as its template says, or set on the document")

## Share a document or file

**Share** sends a document or a file to someone outside ITFlow as a link that ends after a set time. Documents can be printed from the link, and files downloaded. See [Shared links](/documentation/shared-links).
