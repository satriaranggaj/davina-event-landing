export const REFERENCE_IMAGES = {
    hero: '/images/event-hero.jpg',
    products: {
        ac: '/images/reference/ac-standing.jpg',
        catering: '/images/reference/catering-vip.jpg',
        chairs: '/images/reference/futura-chairs.jpg',
        mistyFan: '/images/reference/misty-fan.jpg',
        soundLighting: '/images/reference/sound-lighting.jpg',
    },
};

export function referenceProductImage(name: string): string {
    const value = name.toLowerCase();

    if (/blower|misty|kipas/.test(value)) {
        return REFERENCE_IMAGES.products.mistyFan;
    }

    if (/\bac\b|pendingin/.test(value)) {
        return REFERENCE_IMAGES.products.ac;
    }

    if (/kursi|sofa|vip/.test(value)) {
        return REFERENCE_IMAGES.products.chairs;
    }

    if (/sound|lighting|genset|panggung/.test(value)) {
        return REFERENCE_IMAGES.products.soundLighting;
    }

    if (/meja|makan|gelas|piring|catering|prasmanan/.test(value)) {
        return REFERENCE_IMAGES.products.catering;
    }

    return REFERENCE_IMAGES.hero;
}

export function referenceGalleryImage(title: string, category = ''): string {
    const value = `${title} ${category}`.toLowerCase();

    if (/sound|festival|lighting|gathering/.test(value)) {
        return REFERENCE_IMAGES.products.soundLighting;
    }

    if (/blower|misty|kipas/.test(value)) {
        return REFERENCE_IMAGES.products.mistyFan;
    }

    if (/\bac\b|pendingin/.test(value)) {
        return REFERENCE_IMAGES.products.ac;
    }

    if (/kursi|hajatan|keluarga|ulang tahun|pernikahan|wedding|resepsi|akad/.test(value)) {
        return REFERENCE_IMAGES.products.chairs;
    }

    if (/catering|prasmanan|makan/.test(value)) {
        return REFERENCE_IMAGES.products.catering;
    }

    return REFERENCE_IMAGES.hero;
}

export function applyImageFallback(
    event: Event,
    fallbackSrc: string,
): void {
    const target = event.currentTarget;

    if (
        typeof HTMLImageElement === 'undefined' ||
        !(target instanceof HTMLImageElement)
    ) {
        return;
    }

    const fallbackUrl = new URL(fallbackSrc, window.location.origin).href;

    if (target.src === fallbackUrl) {
        target.hidden = true;

        return;
    }

    target.hidden = false;
    target.src = fallbackUrl;
}
