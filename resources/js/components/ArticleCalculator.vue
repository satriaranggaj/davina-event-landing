<script setup lang="ts">
import { computed, ref } from 'vue';
import {
    calculateAcCapacity,
    calculateWeddingChairs,
} from '@/lib/articleCalculators';

const props = defineProps<{
    type: 'ac-btu' | 'wedding-chairs';
}>();

const lengthM = ref(10);
const widthM = ref(15);
const ceilingHeightM = ref(3.5);
const guests = ref(150);
const activityLevel = ref<'duduk' | 'berdiri' | 'ramai'>('duduk');
const sunExposure = ref(false);
const openDoors = ref(false);

const invitations = ref(300);
const attendancePct = ref(80);
const peakSeatedPct = ref(50);
const vipChairs = ref(20);
const bufferPct = ref(10);

const acResult = computed(() =>
    calculateAcCapacity({
        lengthM: lengthM.value,
        widthM: widthM.value,
        ceilingHeightM: ceilingHeightM.value,
        guests: guests.value,
        activityLevel: activityLevel.value,
        sunExposure: sunExposure.value,
        openDoors: openDoors.value,
    }),
);
const chairResult = computed(() =>
    calculateWeddingChairs({
        invitations: invitations.value,
        attendancePct: attendancePct.value,
        peakSeatedPct: peakSeatedPct.value,
        vipChairs: vipChairs.value,
        bufferPct: bufferPct.value,
    }),
);
</script>

<template>
    <section
        class="my-10 rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8"
        aria-live="polite"
    >
        <template v-if="props.type === 'ac-btu'">
            <h2 class="text-xl font-bold text-slate-900">
                Kalkulator Estimasi Kapasitas AC Standing
            </h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                Perkiraan awal kebutuhan pendinginan. Konfirmasikan kondisi
                listrik dan tata ruang kepada tim teknis sebelum pemesanan.
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <label class="text-sm font-medium text-slate-700">
                    Panjang ruangan (m)
                    <input
                        v-model.number="lengthM"
                        type="number"
                        min="1"
                        max="100"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2"
                    />
                </label>
                <label class="text-sm font-medium text-slate-700">
                    Lebar ruangan (m)
                    <input
                        v-model.number="widthM"
                        type="number"
                        min="1"
                        max="100"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2"
                    />
                </label>
                <label class="text-sm font-medium text-slate-700">
                    Tinggi plafon (m)
                    <input
                        v-model.number="ceilingHeightM"
                        type="number"
                        min="2.4"
                        max="15"
                        step="0.1"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2"
                    />
                </label>
                <label class="text-sm font-medium text-slate-700">
                    Jumlah tamu
                    <input
                        v-model.number="guests"
                        type="number"
                        min="0"
                        max="5000"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2"
                    />
                </label>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-3">
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    Aktivitas
                    <select
                        v-model="activityLevel"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2"
                    >
                        <option value="duduk">Duduk</option>
                        <option value="berdiri">Berdiri / beredar</option>
                        <option value="ramai">Banyak bergerak</option>
                    </select>
                </label>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input v-model="sunExposure" type="checkbox" />
                    Banyak kaca / sinar matahari
                </label>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input v-model="openDoors" type="checkbox" />
                    Pintu sering terbuka
                </label>
            </div>

            <div
                class="mt-6 grid gap-4 rounded-2xl bg-slate-950 p-5 text-white sm:grid-cols-3"
            >
                <div>
                    <p class="text-xs text-slate-300">
                        Beban pendinginan perkiraan
                    </p>
                    <p class="mt-1 text-xl font-bold tabular-nums">
                        {{ acResult.totalBtu.toLocaleString('id-ID') }}
                        BTU/jam
                    </p>
                    <p class="mt-1 text-xs text-slate-300">
                        Luas {{ acResult.areaM2 }} m²
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-300">Rekomendasi unit</p>
                    <p class="mt-1 text-xl font-bold">
                        {{
                            acResult.requiresThreePhase
                                ? `${acResult.recommended5PkUnits} unit AC 5 PK`
                                : `${acResult.recommended1PkUnits} unit AC 1 PK`
                        }}
                    </p>
                    <p class="mt-1 text-xs text-slate-300">
                        Minimal pemesanan dapat berbeda.
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-300">Perkiraan daya</p>
                    <p class="mt-1 text-xl font-bold">
                        {{
                            (
                                acResult.requiresThreePhase
                                    ? acResult.estimatedWatt5Pk
                                    : acResult.estimatedWatt1Pk
                            ).toLocaleString('id-ID')
                        }}
                        Watt
                    </p>
                    <p class="mt-1 text-xs text-slate-300">
                        {{
                            acResult.requiresThreePhase
                                ? 'Perlu konfirmasi listrik 3 phase'
                                : 'Perlu konfirmasi daya 1 phase'
                        }}
                    </p>
                </div>
            </div>
        </template>

        <template v-else>
            <h2 class="text-xl font-bold text-slate-900">
                Kalkulator Estimasi Kursi Futura
            </h2>
            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                Sesuaikan estimasi dengan pola kedatangan tamu dan jumlah kursi
                keluarga atau VIP.
            </p>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <label class="text-sm font-medium text-slate-700">
                    Jumlah undangan
                    <input
                        v-model.number="invitations"
                        type="number"
                        min="10"
                        max="5000"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2"
                    />
                </label>
                <label class="text-sm font-medium text-slate-700">
                    Kehadiran (%)
                    <input
                        v-model.number="attendancePct"
                        type="number"
                        min="10"
                        max="100"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2"
                    />
                </label>
                <label class="text-sm font-medium text-slate-700">
                    Duduk bersamaan (%)
                    <input
                        v-model.number="peakSeatedPct"
                        type="number"
                        min="10"
                        max="100"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2"
                    />
                </label>
                <label class="text-sm font-medium text-slate-700">
                    Kursi keluarga / VIP
                    <input
                        v-model.number="vipChairs"
                        type="number"
                        min="0"
                        max="1000"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2"
                    />
                </label>
                <label class="text-sm font-medium text-slate-700">
                    Kursi cadangan (%)
                    <input
                        v-model.number="bufferPct"
                        type="number"
                        min="0"
                        max="30"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2"
                    />
                </label>
            </div>

            <div
                class="mt-6 grid gap-4 rounded-2xl bg-slate-950 p-5 text-white sm:grid-cols-3"
            >
                <div>
                    <p class="text-xs text-slate-300">Estimasi tamu hadir</p>
                    <p class="mt-1 text-xl font-bold">
                        {{ chairResult.attendingGuests }} orang
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-300">Estimasi kebutuhan</p>
                    <p class="mt-1 text-xl font-bold">
                        {{ chairResult.totalRecommended }} kursi
                    </p>
                </div>
                <div>
                    <p class="text-xs text-slate-300">Jumlah pesanan minimal</p>
                    <p class="mt-1 text-xl font-bold">
                        {{ chairResult.finalOrderQuantity }} pcs
                    </p>
                </div>
            </div>
        </template>

        <p class="mt-4 text-xs leading-relaxed text-slate-500">
            Hasil kalkulator merupakan estimasi, bukan penawaran final. Hubungi
            tim kami untuk konfirmasi kebutuhan dan ketersediaan.
        </p>
    </section>
</template>
