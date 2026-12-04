export type CoolingActivity = 'duduk' | 'berdiri' | 'ramai';

export interface AcCapacityInput {
    lengthM: number;
    widthM: number;
    ceilingHeightM: number;
    guests: number;
    activityLevel: CoolingActivity;
    sunExposure: boolean;
    openDoors: boolean;
}

export interface AcCapacityResult {
    areaM2: number;
    roomBtu: number;
    guestBtu: number;
    totalBtu: number;
    recommended5PkUnits: number;
    recommended1PkUnits: number;
    estimatedWatt5Pk: number;
    estimatedWatt1Pk: number;
    requiresThreePhase: boolean;
}

function finiteOr(value: number, fallback: number): number {
    return Number.isFinite(value) ? value : fallback;
}

export function calculateAcCapacity(
    input: AcCapacityInput,
): AcCapacityResult {
    const length = Math.max(1, finiteOr(input.lengthM, 1));
    const width = Math.max(1, finiteOr(input.widthM, 1));
    const ceiling = Math.max(2.4, finiteOr(input.ceilingHeightM, 2.4));
    const guests = Math.max(0, Math.round(finiteOr(input.guests, 0)));
    const areaM2 = Math.round(length * width * 10) / 10;
    const ceilingMultiplier =
        ceiling > 3.5 ? 1 + Math.min(0.35, (ceiling - 3.5) * 0.1) : 1;
    const roomBtu = Math.round(areaM2 * 550 * ceilingMultiplier);
    const btuPerGuest =
        input.activityLevel === 'ramai'
            ? 600
            : input.activityLevel === 'berdiri'
              ? 550
              : 500;
    const guestBtu = guests * btuPerGuest;
    const baseBtu = roomBtu + guestBtu;
    const extraPct =
        (input.sunExposure ? 0.12 : 0) + (input.openDoors ? 0.15 : 0);
    const totalBtu = baseBtu + Math.round(baseBtu * extraPct);
    const recommended5PkUnits = Math.max(2, Math.ceil(totalBtu / 45000));
    const recommended1PkUnits = Math.max(2, Math.ceil(totalBtu / 9000));
    const requiresThreePhase = totalBtu > 27000 || areaM2 >= 40;

    return {
        areaM2,
        roomBtu,
        guestBtu,
        totalBtu,
        recommended5PkUnits,
        recommended1PkUnits,
        estimatedWatt5Pk: recommended5PkUnits * 5000,
        estimatedWatt1Pk: recommended1PkUnits * 900,
        requiresThreePhase,
    };
}

export interface WeddingChairInput {
    invitations: number;
    attendancePct: number;
    peakSeatedPct: number;
    vipChairs: number;
    bufferPct: number;
}

export interface WeddingChairResult {
    attendingGuests: number;
    guestChairs: number;
    bufferChairs: number;
    totalRecommended: number;
    finalOrderQuantity: number;
}

function clamp(value: number, min: number, max: number, fallback: number) {
    return Math.min(max, Math.max(min, finiteOr(value, fallback)));
}

export function calculateWeddingChairs(
    input: WeddingChairInput,
): WeddingChairResult {
    const invitations = Math.round(clamp(input.invitations, 10, 5000, 10));
    const attendancePct = clamp(input.attendancePct, 10, 100, 80) / 100;
    const peakSeatedPct = clamp(input.peakSeatedPct, 10, 100, 50) / 100;
    const vipChairs = Math.round(clamp(input.vipChairs, 0, 1000, 0));
    const bufferPct = clamp(input.bufferPct, 0, 30, 0) / 100;
    const attendingGuests = Math.round(invitations * attendancePct);
    const guestChairs = Math.round(attendingGuests * peakSeatedPct);
    const totalBeforeBuffer = guestChairs + vipChairs;
    const bufferChairs = Math.round(totalBeforeBuffer * bufferPct);
    const totalRecommended = totalBeforeBuffer + bufferChairs;

    return {
        attendingGuests,
        guestChairs,
        bufferChairs,
        totalRecommended,
        finalOrderQuantity: Math.max(50, totalRecommended),
    };
}
