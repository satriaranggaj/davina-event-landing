import { computed, nextTick, watch } from 'vue';
import type { Ref } from 'vue';

interface OverlayEntry {
    element: Ref<HTMLElement | null>;
    isOpen: Ref<boolean>;
    onEscape: () => void;
    restoreFocus?: () => HTMLElement | null;
}

type OverlayEntries = Record<string, OverlayEntry>;

export function useOverlayFocus(entries: OverlayEntries) {
    const activeEntries = computed(() =>
        Object.values(entries).filter((entry) => entry.isOpen.value),
    );
    const hasOpenOverlay = computed(() => activeEntries.value.length > 0);
    let restoreTarget: HTMLElement | null = null;

    watch(
        activeEntries,
        (active, previous = []) => {
            if (typeof document === 'undefined') {
                return;
            }

            if (previous.length === 0 && active.length > 0) {
                restoreTarget = document.activeElement as HTMLElement | null;
            }

            if (active.length > 0) {
                const current = active[active.length - 1];

                void nextTick(() => {
                    if (!current?.isOpen.value) {
                        return;
                    }

                    const element = current.element.value;
                    const initialFocus =
                        element?.querySelector<HTMLElement>(
                            '[data-overlay-initial-focus]',
                        );

                    (initialFocus ?? element)?.focus();
                });

                return;
            }

            if (previous.length > 0) {
                const previousOverlay = previous[previous.length - 1];
                const target =
                    previousOverlay?.restoreFocus?.() ?? restoreTarget;
                restoreTarget = null;

                void nextTick(() => {
                    if (target?.isConnected) {
                        target.focus();
                    }
                });
            }
        },
        { flush: 'post' },
    );

    function handleOverlayKeydown(event: KeyboardEvent): void {
        const current = activeEntries.value[activeEntries.value.length - 1];
        const element = current?.element.value;

        if (!current || !element) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
            current.onEscape();

            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusableElements = Array.from(
            element.querySelectorAll<HTMLElement>(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
            ),
        );
        const first = focusableElements[0];
        const last = focusableElements[focusableElements.length - 1];

        if (!first || !last) {
            event.preventDefault();
            element.focus();

            return;
        }

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }

    return { hasOpenOverlay, handleOverlayKeydown };
}
