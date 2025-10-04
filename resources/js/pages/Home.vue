<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, ref, watch } from 'vue';
import { LineChart } from '@/components/ui/chart-line';
import {AppPageProps} from "@/types";

type Entry = { timestamp: string; bid: number; ask: number };

// Sample fallback data in dictionary format
const sampleEntries: Entry[] = [
    { timestamp: '10:00', bid: 61050, ask: 61080 },
    { timestamp: '10:05', bid: 61070, ask: 61100 },
    { timestamp: '10:10', bid: 61040, ask: 61070 },
    { timestamp: '10:15', bid: 61090, ask: 61120 },
    { timestamp: '10:20', bid: 61110, ask: 61140 },
    { timestamp: '10:25', bid: 61100, ask: 61120 },
    { timestamp: '10:30', bid: 61130, ask: 61160 },
];

const page = usePage<AppPageProps>();
const data = ref<Entry[]>([...sampleEntries]);
const isLive = ref(false);
const isEmpty = ref(true);
let intervalId: number | undefined;
const clearing = ref(false);

// React to Inertia-provided entries
watch(
    () => (page.props as any).entries as Entry[] | undefined,
    (entries) => {
        const arr = Array.isArray(entries) ? entries : [];
        isEmpty.value = arr.length === 0;
        data.value = isEmpty.value ? [...sampleEntries] : arr;
    },
    { immediate: true }
);

async function clearData() {
    clearing.value = true;
    router.delete(`/orderbook/${encodeURIComponent('BTC-USD')}`,
        {
            preserveScroll: true,
            onFinish: () => { clearing.value = false; },
            onSuccess: async () => {
                await loadData();
            },
            onError: async () => {
                await loadData();
            },
        }
    );
}

async function loadData() {
    router.get('/', { productCode: 'BTC-USD' }, {
        only: ['entries', 'errors'],
        preserveScroll: true,
        preserveState: true,
        replace: true,
    });
}

function startRefreshing() {
    if (intervalId) return;
    isLive.value = true;
    loadData();
    intervalId = window.setInterval(loadData, 5000) as number;
}

function stopRefreshing() {
    isLive.value = false;
    if (intervalId) {
        clearInterval(intervalId);
        intervalId = undefined;
    }
}

onBeforeUnmount(() => {
    if (intervalId) clearInterval(intervalId);
});
</script>

<template>
    <div class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#ff12ce] lg:justify-center lg:p-8 dark:bg-[#0a0a0a]">
        <div class="w-full max-w-4xl">
            <h1 class="mb-4 text-2xl font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Orange Zadanie - Spread Graph</h1>

            <div v-if="(page.props as any).errors?.productCode?.length" class="mb-4 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700 dark:border-red-900/30 dark:bg-red-950/40 dark:text-red-300">
                {{ (page.props as any).errors.productCode[0] }}
            </div>

            <div class="mb-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button
                        v-if="!isLive"
                        @click="startRefreshing"
                        class="rounded-md bg-[#1b1b18] px-3 py-1.5 text-sm text-white shadow hover:opacity-90 dark:bg-[#EDEDEC] dark:text-[#0a0a0a]"
                    >Start fetching</button>
                    <button
                        v-else
                        @click="stopRefreshing"
                        class="rounded-md bg-[#ef4444] px-3 py-1.5 text-sm text-white shadow hover:opacity-90"
                    >Stop fetching</button>
                    <span class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Refreshes every 5s, shows last 1 minute</span>
                </div>
                <div class="shrink-0">
                    <button
                        @click="clearData"
                        :disabled="clearing"
                        class="rounded-md bg-[#1b1b18] px-3 py-1.5 text-sm text-white shadow hover:opacity-90 disabled:opacity-50 dark:bg-[#EDEDEC] dark:text-[#0a0a0a]"
                        title="Remove all order book data"
                    >
                        <span v-if="!clearing">Clear</span>
                        <span v-else>Clearing...</span>
                    </button>
                </div>
            </div>

            <LineChart
                :data="data"
                index="timestamp"
                :categories="['bid', 'ask']"
                :colors="['red', 'green']"
                :show-x-axis="true"
                :show-y-axis="true"
                :y-formatter="(tick, i) => {
              return typeof tick === 'number'
                ? `$ ${new Intl.NumberFormat('us').format(tick).toString()}`
                : ''
            }"
            />

            <p class="mt-4 text-sm text-[#706f6c] dark:text-[#A1A09A]">
        <span v-if="isEmpty">
          Database currently has no order book data. Showing sample data. To start collecting, run:
          <code class="rounded bg-black/5 px-1 py-0.5 text-xs dark:bg:white/10">php artisan schedule:work</code>
        </span>
                <span v-else>
          Live Bid (red) and Ask (green) over time.
        </span>
            </p>
        </div>
    </div>
</template>
