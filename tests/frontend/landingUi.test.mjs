import assert from 'node:assert/strict';
import { existsSync, readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import { dirname, resolve } from 'node:path';
import test from 'node:test';
import { baseParse, NodeTypes } from '@vue/compiler-dom';
import { parse as parseSfc } from '@vue/compiler-sfc';
import ts from 'typescript';

const require = createRequire(import.meta.url);

function loadTs(file) {
    const path = resolve(file);

    if (!existsSync(path)) {
        return {};
    }

    const source = ts.transpileModule(readFileSync(path, 'utf8'), {
        compilerOptions: { module: ts.ModuleKind.CommonJS },
    }).outputText;
    const module = { exports: {} };

    new Function('require', 'module', 'exports', source)(
        (id) =>
            id.startsWith('.')
                ? loadTs(resolve(dirname(path), `${id}.ts`))
                : require(id),
        module,
        module.exports,
    );

    return module.exports;
}

function parseTemplate(file) {
    const source = readFileSync(file, 'utf8');
    const { descriptor, errors } = parseSfc(source, { filename: file });

    assert.deepEqual(errors, []);
    assert.ok(descriptor.template);

    return baseParse(descriptor.template.content);
}

function walk(node, visit) {
    visit(node);

    for (const child of node.children ?? []) {
        walk(child, visit);
    }
}

function elements(ast) {
    const found = [];

    walk(ast, (node) => {
        if (node.type === NodeTypes.ELEMENT) {
            found.push(node);
        }
    });

    return found;
}

function staticAttribute(element, name) {
    const attribute = element.props.find(
        (property) =>
            property.type === NodeTypes.ATTRIBUTE && property.name === name,
    );

    return attribute?.value?.content ?? null;
}

function directiveExpression(element, name) {
    const directive = element.props.find(
        (property) =>
            property.type === NodeTypes.DIRECTIVE &&
            ['bind', 'on'].includes(property.name) &&
            property.arg?.content === name,
    );

    return directive?.exp?.content ?? null;
}

function structuralDirectiveExpression(element, name) {
    const directive = element.props.find(
        (property) =>
            property.type === NodeTypes.DIRECTIVE && property.name === name,
    );

    return directive?.exp?.content ?? null;
}

function accessibleNameSources(element) {
    const sources = [];
    const staticName = staticAttribute(element, 'aria-label');

    if (staticName) {
        sources.push({ value: staticName, dynamic: false });
    }

    const boundName = directiveExpression(element, 'aria-label');

    if (boundName) {
        const literalPrefix = boundName
            .split('${')[0]
            .replace(/^[\s`'"(]+/, '')
            .replace(/[\s,:`'")]+$/, '');

        if (literalPrefix) {
            sources.push({ value: literalPrefix, dynamic: true });
        }
    }

    return sources;
}

const landingFile = 'resources/js/pages/LandingPage.vue';
const landingSource = readFileSync(landingFile, 'utf8');
const landingAst = parseTemplate(landingFile);
const landingElements = elements(landingAst);
const variantFile = 'resources/js/components/ProductVariantOrderForm.vue';
const variantAst = parseTemplate(variantFile);
const variantElements = elements(variantAst);

test('landing uses approved visual tokens and stable section markers', () => {
    for (const [token, value] of Object.entries({
        '--landing-ink': '#29261f',
        '--landing-night': '#0d0f16',
        '--landing-gold': '#caa86a',
        '--landing-gold-soft': '#e8d4a7',
        '--landing-cream': '#f7f3eb',
        '--landing-ivory': '#faf7f2',
        '--landing-brown': '#4c4030',
        '--landing-line': '#e8e1d5',
    })) {
        assert.match(
            landingSource,
            new RegExp(`${token}\\s*:\\s*${value}`, 'i'),
        );
    }

    assert.match(landingSource, /data-landing-root/);
    assert.match(landingSource, /break-words/);

    for (const section of [
        'hero',
        'services',
        'catalog',
        'gallery',
        'about',
        'testimonials',
        'faq',
        'map',
        'contact',
    ]) {
        assert.match(
            landingSource,
            new RegExp(`data-landing-section="${section}"`),
        );
    }

    for (const card of [
        'service',
        'product',
        'gallery',
        'feature',
        'testimonial',
    ]) {
        assert.match(landingSource, new RegExp(`data-landing-card="${card}"`));
    }
});

test('landing keeps catalog and commerce bindings intact', () => {
    assert.match(landingSource, /selectedCategory/);
    assert.match(landingSource, /filteredProducts/);
    assert.match(landingSource, /filteredProducts\.length === 0/);
    assert.match(landingSource, /catalogPriceLabel\(product\)/);
    assert.match(
        landingSource,
        /catalogAddToCart\(product\)/,
    );
    assert.match(landingSource, /addToCart\(product,\s*qty,\s*variant\)/);
    assert.match(
        landingSource,
        /handleProductImageError\(\$event,\s*product\)/,
    );
});

test('variant order form keeps selection and quantity semantics', () => {
    const variantForm = variantElements.find(
        (element) =>
            staticAttribute(element, 'data-landing-card') === 'variant-form',
    );
    const variantButtons = variantElements.filter(
        (element) => element.tag === 'button',
    );
    const quantityInput = variantElements.find(
        (element) => element.tag === 'input',
    );

    assert.ok(variantForm);
    assert.ok(
        variantButtons.some((button) =>
            directiveExpression(button, 'aria-pressed')?.includes(
                'selectedId === variant.id',
            ),
        ),
    );
    assert.match(
        directiveExpression(quantityInput, 'aria-label') ?? '',
        /Jumlah/,
    );
});

test('landing exposes four named modal dialogs with resolvable titles', () => {
    const overlays = landingElements.filter((element) =>
        staticAttribute(element, 'data-landing-overlay'),
    );

    assert.deepEqual(
        overlays
            .map((element) => staticAttribute(element, 'data-landing-overlay'))
            .sort(),
        ['cart', 'checkout', 'gallery', 'product'],
    );

    for (const overlay of overlays) {
        assert.equal(staticAttribute(overlay, 'role'), 'dialog');
        assert.equal(staticAttribute(overlay, 'aria-modal'), 'true');
        assert.equal(staticAttribute(overlay, 'tabindex'), '-1');

        const titleId = staticAttribute(overlay, 'aria-labelledby');
        assert.ok(titleId);
        assert.ok(
            landingElements.some(
                (element) => staticAttribute(element, 'id') === titleId,
            ),
        );
    }
});

test('landing form labels point to unique existing controls', () => {
    const labels = landingElements.filter((element) => element.tag === 'label');
    const controlIds = new Set(
        landingElements
            .map((element) => staticAttribute(element, 'id'))
            .filter(Boolean),
    );
    const linkedIds = labels.map((label) => staticAttribute(label, 'for'));

    for (const label of labels) {
        const controlId = staticAttribute(label, 'for');
        assert.ok(controlId, 'Every landing label must reference a control');
        assert.ok(
            controlIds.has(controlId),
            `Label target ${controlId} must exist`,
        );
    }

    assert.equal(new Set(linkedIds).size, linkedIds.length);

    for (const requiredId of [
        'consultation-name',
        'consultation-message',
        'checkout-name',
        'checkout-phone',
        'checkout-purpose',
        'checkout-date',
        'checkout-time',
        'checkout-address',
        'checkout-location',
        'checkout-notes',
    ]) {
        assert.ok(linkedIds.includes(requiredId));
    }
});

test('landing icon controls expose explicit accessible names', () => {
    const accessibleNames = landingElements
        .filter((element) => element.tag === 'button')
        .flatMap((element) => accessibleNameSources(element));

    for (const requiredName of [
        'Buka menu navigasi',
        'Produk sebelumnya',
        'Produk berikutnya',
        'Tutup galeri',
        'Galeri sebelumnya',
        'Galeri berikutnya',
        'Tutup detail produk',
        'Lihat detail produk',
        'Tutup keranjang',
        'Tutup checkout',
        'Buka keranjang',
    ]) {
        assert.ok(
            accessibleNames.some((source) =>
                source.dynamic
                    ? source.value.startsWith(requiredName)
                    : source.value === requiredName,
            ),
            `Missing accessible name: ${requiredName}`,
        );
    }
});

test('overlay focus manager focuses, traps, escapes, and restores trigger', async () => {
    const { useOverlayFocus } = loadTs(
        'resources/js/composables/useOverlayFocus.ts',
    );

    assert.equal(
        typeof useOverlayFocus,
        'function',
        'useOverlayFocus must exist',
    );

    const { nextTick, ref } = require('vue');
    const trigger = createFocusable('trigger');
    const first = createFocusable('first');
    const last = createFocusable('last');
    const initial = createFocusable('initial');
    const overlay = createOverlay([first, last], initial);

    globalThis.document = {
        activeElement: trigger,
    };

    const productOpen = ref(false);
    const galleryOpen = ref(false);
    const cartOpen = ref(false);
    const checkoutOpen = ref(false);
    const entries = {
        product: {
            element: ref(overlay),
            isOpen: productOpen,
            onEscape: () => {
                productOpen.value = false;
            },
        },
        gallery: {
            element: ref(null),
            isOpen: galleryOpen,
            onEscape: () => {
                galleryOpen.value = false;
            },
        },
        cart: {
            element: ref(null),
            isOpen: cartOpen,
            onEscape: () => {
                cartOpen.value = false;
            },
        },
        checkout: {
            element: ref(null),
            isOpen: checkoutOpen,
            onEscape: () => {
                checkoutOpen.value = false;
            },
        },
    };

    const controller = useOverlayFocus(entries);

    assert.equal(controller.hasOpenOverlay.value, false);

    productOpen.value = true;
    await nextTick();
    await nextTick();

    assert.equal(controller.hasOpenOverlay.value, true);
    assert.equal(globalThis.document.activeElement, initial);

    globalThis.document.activeElement = last;
    const forwardEvent = createKeyboardEvent('Tab');
    controller.handleOverlayKeydown(forwardEvent);

    assert.equal(globalThis.document.activeElement, first);
    assert.equal(forwardEvent.defaultPrevented, true);

    globalThis.document.activeElement = first;
    const backwardEvent = createKeyboardEvent('Tab', true);
    controller.handleOverlayKeydown(backwardEvent);

    assert.equal(globalThis.document.activeElement, last);

    const escapeEvent = createKeyboardEvent('Escape');
    controller.handleOverlayKeydown(escapeEvent);

    assert.equal(productOpen.value, false);
    assert.equal(escapeEvent.defaultPrevented, true);

    await nextTick();
    await nextTick();

    assert.equal(globalThis.document.activeElement, trigger);

    delete globalThis.document;
});

test('AC calculator accounts for room area, guests, and exposure', () => {
    const { calculateAcCapacity } = loadTs(
        'resources/js/lib/articleCalculators.ts',
    );
    const result = calculateAcCapacity({
        lengthM: 10,
        widthM: 8,
        ceilingHeightM: 3,
        guests: 100,
        activityLevel: 'ramai',
        sunExposure: true,
        openDoors: true,
    });

    assert.deepEqual(result, {
        areaM2: 80,
        roomBtu: 44000,
        guestBtu: 60000,
        totalBtu: 132080,
        recommended5PkUnits: 3,
        recommended1PkUnits: 15,
        estimatedWatt5Pk: 15000,
        estimatedWatt1Pk: 13500,
        requiresThreePhase: true,
    });
});

test('wedding chair calculator rounds attendance and applies a buffer', () => {
    const { calculateWeddingChairs } = loadTs(
        'resources/js/lib/articleCalculators.ts',
    );
    const result = calculateWeddingChairs({
        invitations: 100,
        attendancePct: 80,
        peakSeatedPct: 50,
        vipChairs: 10,
        bufferPct: 20,
    });

    assert.deepEqual(result, {
        attendingGuests: 80,
        guestChairs: 40,
        bufferChairs: 10,
        totalRecommended: 60,
        finalOrderQuantity: 60,
    });

    const bounded = calculateWeddingChairs({
        invitations: Number.NaN,
        attendancePct: Number.NaN,
        peakSeatedPct: 100,
        vipChairs: 0,
        bufferPct: 0,
    });

    assert.equal(bounded.attendingGuests, 8);
    assert.equal(bounded.finalOrderQuantity, 50);
});

test('reference product images exist for missing media fallbacks', () => {
    const {
        REFERENCE_IMAGES,
        referenceGalleryImage,
        referenceProductImage,
    } = loadTs('resources/js/lib/referenceImages.ts');
    const paths = [
        REFERENCE_IMAGES.hero,
        ...Object.values(REFERENCE_IMAGES.products),
    ];

    for (const path of paths) {
        assert.ok(
            existsSync(resolve('public', path.slice(1))),
            `Missing referenced asset: ${path}`,
        );
    }

    assert.equal(
        referenceProductImage('Kipas Blower Embun'),
        REFERENCE_IMAGES.products.mistyFan,
    );
    assert.equal(
        referenceGalleryImage('Festival Musik'),
        REFERENCE_IMAGES.products.soundLighting,
    );
    assert.equal(
        referenceGalleryImage('Pernikahan Adat Jawa'),
        REFERENCE_IMAGES.products.chairs,
    );
    assert.equal(
        referenceGalleryImage('Panduan AC Standing'),
        REFERENCE_IMAGES.products.ac,
    );
});

test('catalog renders real pagination and selectable variants', () => {
    assert.doesNotMatch(landingSource, /\{\/\*[\s\S]*?\*\/\}/);
    assert.match(landingSource, /v-for="product in paginatedProducts"/);
    assert.match(landingSource, /aria-pressed=[\s\S]*catalogVariant\(product\)/);
    assert.match(landingSource, /function catalogCanAdd\(product: Product\)/);
    assert.match(landingSource, /const totalCatalogPages = computed/);
});

test('hero carousel updates its background and product detail can be browsed', () => {
    assert.match(landingSource, /const currentHeroProduct = computed/);
    assert.match(landingSource, /const heroBackgroundImage = computed/);
    assert.match(landingSource, /:src="heroBackgroundImage"/);
    assert.match(
        landingSource,
        /function navigateSelectedProduct\(direction: -1 \| 1\)/,
    );
    assert.equal(
        (landingSource.match(/aria-label="Produk detail sebelumnya"/g) ?? [])
            .length,
        2,
    );
    assert.equal(
        (landingSource.match(/aria-label="Produk detail berikutnya"/g) ?? [])
            .length,
        2,
    );
});

test('cart stays in the floating control and map has an embed fallback', () => {
    const cartButtons = landingElements.filter(
        (element) =>
            element.tag === 'button' &&
            (directiveExpression(element, 'aria-label') ?? '').includes(
                'Buka keranjang',
            ),
    );

    assert.equal(cartButtons.length, 1);
    assert.match(
        structuralDirectiveExpression(cartButtons[0], 'if') ?? '',
        /cartCount > 0/,
    );
    assert.doesNotMatch(landingSource, /v-html=/);
    assert.match(
        landingSource,
        /:src="mapEmbedUrl"[\s\S]*maps\?q=Bekasi%2C%20Indonesia&output=embed/,
    );
});

test('brand navigation returns home and highlights active sections and pages', () => {
    const logoButton = landingElements.find(
        (element) =>
            element.tag === 'button' &&
            staticAttribute(element, 'aria-label') === 'Kembali ke Beranda',
    );
    const publicLayout = readFileSync(
        resolve('resources/js/components/PublicSiteLayout.vue'),
        'utf8',
    );

    assert.ok(logoButton);
    assert.equal(directiveExpression(logoButton, 'click'), 'scrollToTop');
    assert.match(landingSource, /function scrollToTop\(\): void/);
    assert.match(landingSource, /src="\/favicon_io\/apple-touch-icon\.png"/);
    assert.match(landingSource, /{{\s*businessService\s*\|\|/);
    assert.match(publicLayout, /function isCurrentPage\(href: string\)/);
    assert.match(publicLayout, /:aria-current=/);
});

test('shared public navbar includes the more sections and contact links', () => {
    const publicLayout = readFileSync(
        resolve('resources/js/components/PublicSiteLayout.vue'),
        'utf8',
    );

    for (const section of [
        'gallery',
        'tentang-kami',
        'testimonial',
        'faq',
        'maps',
    ]) {
        assert.ok(publicLayout.includes(`href: '/#${section}'`));
    }

    assert.equal((publicLayout.match(/href="\/#contact"/g) ?? []).length, 2);
    assert.match(publicLayout, /v-if="moreMenuOpen"/);
    assert.match(publicLayout, /v-if="mobileMoreOpen"/);
});

function createFocusable(name) {
    return {
        name,
        isConnected: true,
        focus() {
            globalThis.document.activeElement = this;
        },
    };
}

function createOverlay(focusables, initialFocus) {
    return {
        isConnected: true,
        focus() {
            globalThis.document.activeElement = this;
        },
        querySelector(selector) {
            return selector.includes('data-overlay-initial-focus')
                ? initialFocus
                : null;
        },
        querySelectorAll() {
            return focusables;
        },
    };
}

function createKeyboardEvent(key, shiftKey = false) {
    return {
        key,
        shiftKey,
        defaultPrevented: false,
        preventDefault() {
            this.defaultPrevented = true;
        },
        stopPropagation() {},
    };
}
