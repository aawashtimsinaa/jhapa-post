# The Jhapa News

Website: https://aawashtimsinaa.github.io/jhapa-post/

## Turn the website on (once)
1. Settings > General > Danger Zone > Change visibility > Public.
2. Settings > Pages > Source: "Deploy from a branch", Branch: `main`, folder `/ (root)` > Save.
3. Wait a few minutes.

## Add news
1. Open the `_posts` folder > Add file > Create new file.
2. Name it `YEAR-MONTH-DAY-short-name.md`, for example `2026-12-23-road-news.md`.
3. Paste this, change it, then click Commit changes:

```
---
title: "Your headline"
category: Jhapa
image: road.jpg
---
Write the news here. Leave an empty line between paragraphs.
```

Categories (spell exactly): Jhapa, Koshi, National, Politics, Sports, Business, Entertainment, World.
Remove the `image:` line if there is no photo. A story dated in the future will not appear.

## Add a photo
Open `images` > Add file > Upload files. Use the same file name in `image:`.

## Edit or remove news
Open the file in `_posts`. Use the pencil to edit, or "..." > Delete file, then Commit changes.
The photo stays in `images` until you delete it too.

## Security
Turn on two-factor authentication for your GitHub account. Everything in a public repository,
including old versions of deleted news, can be seen by anyone.
