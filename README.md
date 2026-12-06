# Showcase for ebook-fonts

**This repository is just to make the source code available.** You can visit the interactive showcase here: [ebook-fonts.nicoverbruggen.be](https://ebook-fonts.nicoverbruggen.be).

A website to showcase my [font collection](https://github.com/nicoverbruggen/ebook-fonts). Browse and preview fonts with adjustable size, line height, dark mode, and bezel color.

Choose a reading sample to filter the collection for Latin, Greek, Russian Cyrillic, Ukrainian Cyrillic, or Hebrew. A family appears only if every included style has glyphs for all characters in the selected repertoire and all excerpts for that character set. The repertoires are defined in `src/character_sets.php`. These are defined reading sets, not complete Unicode blocks or a guarantee of language or shaping support. Latin checks the basic A–Z and a–z alphabet; Greek checks modern Greek; Russian and Ukrainian each check their full alphabet, including Ґ, Є, І, and Ї for Ukrainian. Other languages and historical forms can require more characters. Coverage comes from each font's Unicode `cmap` table, using formats 4 and 12. Unreadable or unsupported tables do not qualify.

The reading sample picker sits above the reader. It selects an excerpt and its character set together. The credit below the reader updates with the title, author, source link, and reuse terms. The excerpts retain the source text, including punctuation and Hebrew vowel marks.

| Sample | Source | Reuse |
| --- | --- | --- |
| *Warbreaker*, Brandon Sanderson | [Author’s rights explanation](https://www.brandonsanderson.com/blogs/blog/warbreaker-rights-explanation) | [CC BY-NC-ND 3.0 US](https://creativecommons.org/licenses/by-nc-nd/3.0/us/). Noncommercial use only; do not alter the text. |
| *Alice’s Adventures in Wonderland*, Lewis Carroll | [Source edition](https://www.gutenberg.org/ebooks/11), chapter I | Public domain text. |
| *Παραμύθι χωρίς όνομα*, Penelope Delta | [Source edition](https://www.gutenberg.org/ebooks/42962), chapter A | Public domain text. |
| *Каштанка*, Anton Chekhov | [Source edition](https://ilibrary.ru/text/1146/p.1/index.html), chapter 1 | Public domain text. |
| *Intermezzo*, Mykhailo Kotsiubynsky | [Source edition](https://uk.wikisource.org/wiki/Твори_(Коцюбинський,_1955)/2/Intermezzo), 1955 edition, field passage | Public domain text. |
| *ספיח*, Haim Nahman Bialik | [Source edition](https://benyehuda.org/read/6377), chapter 1 | Public domain text. |

Source notices checked on 25 October 2026. The public domain excerpts contain only the original literary text, without illustrations, introductions, or editorial notes. The source libraries mark these texts as public domain. The authors also died more than 70 years ago, the general EU literary copyright term. *Warbreaker* remains subject to its separate license; a commercial version of this showcase needs to omit it or obtain permission.

## Project structure

```
public/          Web root (served to browsers)
  assets/        CSS, JS, SVGs, favicons
src/             PHP includes (not web-accessible)
  load_fonts.php Scans the font repo and builds the font list
  character_sets.php Defines character repertoires and required codepoints
  font_coverage.php Reads Unicode character maps from font files
  reading_samples.php Stores excerpts, source links, and reuse terms
```

## Local development

```bash
./serve-locally.sh
```

Starts a PHP dev server on `http://localhost:8888`. Set `PORT` to use a different port.

The font collection must be present at `public/repos/ebook-fonts`, with its `fonts` directory inside it. Use the `develop` version of [ebook-fonts](https://github.com/nicoverbruggen/ebook-fonts). This local copy is ignored by Git.

Run `php tests/font_coverage.php` for the character map checks. With the local server running, run `node tests/character_sets.cjs` for headless desktop and mobile checks. Install the locked dependencies with `npm ci` and Chromium with `npx playwright install chromium` first. Browser screenshots go in `.cache/`.

## Deployment

Create an application in Coolify and choose **Dockerfile** as the build pack. The included image uses PHP 8.5, PHP-FPM, and Nginx, and exposes port `8080`; no custom build or start command is necessary.

The latest `develop` version of [ebook-fonts](https://github.com/nicoverbruggen/ebook-fonts) is cloned into the image during each build. The fonts are included in that repository, so no separate font download is needed. Production requests are served by Nginx and PHP-FPM rather than PHP's development server.

## OG image

The Open Graph image (`public/assets/favicon/og-image.png`) is a 1200x630 PNG screenshot of the app. To regenerate it:

```bash
./generate-og-image.sh
```

This starts the PHP server, takes a screenshot at 2x (2400x1260) via Playwright, then resizes and optimizes with `magick` and `pngquant`. If the fonts repo isn't cloned yet, it will be cloned automatically.

Requires `imagemagick`, `pngquant` (`brew install pngquant`), and Playwright (`npx playwright install chromium`).
