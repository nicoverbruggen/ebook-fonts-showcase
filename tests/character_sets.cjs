const assert = require("node:assert/strict");
const { chromium } = require("playwright");

(async () => {
  const browser = await chromium.launch({ headless: true });
  try {
    for (const viewport of [{ width: 1440, height: 1100 }, { width: 390, height: 844 }]) {
      const page = await browser.newPage({ viewport });
      const errors = [];
      page.on("pageerror", error => errors.push(error.message));
      page.on("response", response => {
        if (response.status() >= 400) errors.push(`${response.status()} ${response.url()}`);
      });
      await page.goto(process.env.TEST_URL || "http://localhost:8888");
      assert.equal(await page.title(), "eBook Fonts Showcase", "The test URL must serve this project");
      await page.waitForFunction(() => document.querySelector("#sampleArea p"));
      assert.equal(await page.locator("#characterSetSelect").count(), 0);
      assert.equal(await page.locator(".sample-picker.panel").count(), 0);
      const sets = await page.evaluate(() => Object.keys(characterSets));
      assert.deepEqual(sets, ["latin", "greek", "cyrillic", "ukrainian", "hebrew"]);
      const samples = await page.evaluate(() => Object.keys(readingSamples));
      assert.equal(samples.length, 6);
      for (const id of [...samples, "warbreaker", "safiah", "intermezzo", "alice"]) {
        await page.selectOption("#sampleSelect", id);
        const sample = await page.evaluate(() => readingSamples[activeSample]);
        assert.equal(await page.evaluate(() => activeCharacterSet), sample.characterSet);
        if (id === "intermezzo") {
          assert.equal(await page.locator("#sampleArea").getAttribute("lang"), "uk");
          assert.equal(sample.author, "Mykhailo Kotsiubynsky");
        }
        const expectedText = await page.evaluate(html => {
          const template = document.createElement("template");
          template.innerHTML = html;
          return template.content.textContent;
        }, sample.html);
        assert.equal(await page.locator("#sampleArea").textContent(), expectedText);
        assert.equal(await page.locator("#previewBook").textContent(), sample.title);
        assert.equal(await page.locator("#previewTitle").textContent(), sample.chapter);
        assert.equal(await page.locator("#sampleAttribution a").first().getAttribute("href"), sample.source);
        assert.equal(await page.locator("#sampleAttribution a").last().getAttribute("href"), sample.rightsUrl);
        assert((await page.locator("#sampleAttribution").textContent()).includes(sample.author));
        assert((await page.locator("#sampleAttribution").textContent()).includes(sample.rights));
        assert.equal(await page.locator("#sampleArea").getAttribute("dir"), sample.characterSet === "hebrew" ? "rtl" : "ltr");
        const picker = await page.locator(".sample-picker").boundingBox();
        const reader = await page.locator(".reader").boundingBox();
        const credit = await page.locator("#sampleAttribution").boundingBox();
        assert(picker.y + picker.height <= reader.y);
        assert(credit.y >= reader.y + reader.height);
      }
      const counts = {};
      for (const id of [...sets, "latin", "hebrew", "greek", "latin"]) {
        const previousFamily = await page.evaluate(() => activeFamily);
        const sampleId = await page.evaluate(set => Object.keys(readingSamples).find(key => readingSamples[key].characterSet === set), id);
        await page.selectOption("#sampleSelect", sampleId);
        const state = await page.evaluate(() => {
          const available = sortFonts().filter(font => font.files.every(info =>
            (fontCoverage[info.file] || []).includes(activeCharacterSet)));
          return {
            expected: available.map(font => font.family),
            options: [...fontSelect.options].map(option => option.value),
            cards: [...document.querySelectorAll(".font-card")].map(card => card.textContent.trim()),
            active: activeFamily, selected: fontSelect.value,
            disabled: fontSelect.disabled, empty: !noFonts.hidden,
            text: sampleArea.textContent, dir: sampleArea.dir,
            expectedDir: characterSets[activeCharacterSet].dir,
            attribution: !document.querySelector(".attribution").hidden,
          };
        });
        assert.deepEqual([...state.options].sort(), [...state.expected].sort());
        assert.deepEqual([...state.cards].sort(), [...state.expected].sort());
        assert.equal(state.empty, !state.expected.length);
        assert.equal(state.disabled, !state.expected.length);
        assert.equal(state.active, state.selected);
        assert.equal(state.active, state.expected.includes(previousFamily) ? previousFamily : (state.expected[0] || ""));
        if (state.expected.length) {
          assert(state.expected.includes(state.active));
          assert.equal(state.dir, state.expectedDir);
          assert.equal(state.attribution, true);
          if (viewport.width > 1050) {
            await page.locator(".font-card").first().click();
          } else {
            await page.selectOption("#fontSelect", state.expected.at(-1));
          }
          assert.equal(await page.locator(".font-card.is-active").count(), 1);
        } else {
          assert.match(state.text, /No .* preview available/);
          assert.equal(state.attribution, false);
          assert.equal(await page.locator(".font-card.is-active").count(), 0);
        }
        counts[id] = state.expected.length;
        if (id === "hebrew" || id === "greek" || id === "ukrainian") {
          await page.evaluate(() => document.fonts.ready);
          await page.screenshot({ path: `.cache/${id}-${viewport.width}.png`, fullPage: true, animations: "disabled" });
        }
      }
      await page.selectOption("#sampleSelect", "safiah");
      // Keep the empty state covered even though unsupported scripts are omitted.
      const savedCoverage = await page.evaluate(() => {
        const saved = structuredClone(fontCoverage);
        Object.keys(fontCoverage).forEach(file => { fontCoverage[file] = []; });
        updateFontList();
        return saved;
      });
      assert.equal(await page.locator("#noFonts").isVisible(), true);
      assert.equal(await page.locator("#fontSelect").isDisabled(), true);
      assert.equal(await page.locator("#sampleAttribution").isVisible(), false);
      assert.match(await page.locator("#sampleArea").textContent(), /No Hebrew preview available/);
      await page.evaluate(saved => {
        Object.assign(fontCoverage, saved);
        updateFontList();
      }, savedCoverage);
      assert.equal(await page.locator("#noFonts").isVisible(), false);
      await page.locator('label[for="darkModeToggle"]').click();
      await page.locator("#sizeRange").fill("28");
      assert.equal(await page.locator("#sampleArea").evaluate(el => el.style.fontSize), "28px");
      assert.equal(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), true);
      await page.evaluate(() => document.fonts.ready);
      await page.screenshot({ path: `.cache/character-sets-${viewport.width}.png`, fullPage: true, animations: "disabled" });
      assert.deepEqual(errors, []);
      console.log(`${viewport.width}px:`, counts);
      await page.close();
    }
  } finally {
    await browser.close();
  }
})().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
