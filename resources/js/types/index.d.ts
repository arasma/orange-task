import { InertiaLinkProps } from '@inertiajs/vue3';
import type { LucideIcon } from 'lucide-vue-next';

export type AppPageProps<
    T extends Record<string, unknown> = Record<string, unknown>,
> = T & {
    entries?: Entry[];
    errors?: Record<string, string[]>
};
