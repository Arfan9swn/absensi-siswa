import { ref, computed } from 'vue';

export type ErrorSource = 'frontend' | 'api' | 'backend' | 'database';

export interface ErrorToast {
  id: string;
  source: ErrorSource;
  message: string;
  code: string;
  status?: number;
  route?: string;
  component?: string;
  correlationId?: string;
  timestamp: string;
  details?: Record<string, unknown> | string[] | null;
  dismissed: boolean;
  expanded: boolean;
}

const toasts = ref<ErrorToast[]>([]);
const MAX_VISIBLE = 5;
const DEDUPE_WINDOW_MS = 2000;
const lastPush = new Map<string, number>();

function dedupeKey(raw: Partial<ErrorToast>): string {
  return [raw.code ?? '', raw.route ?? '', raw.message ?? ''].join('|');
}

function generateId(): string {
  return typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function'
    ? crypto.randomUUID()
    : Math.random().toString(36).slice(2) + Date.now().toString(36);
}

export function useErrorStore() {
  const push = (raw: Partial<ErrorToast>): void => {
    const now = Date.now();
    const key = dedupeKey(raw);
    const last = lastPush.get(key);
    if (last !== undefined && now - last < DEDUPE_WINDOW_MS) {
      return;
    }
    lastPush.set(key, now);

    const critical =
      (raw.status ?? 0) >= 500 || raw.source === 'database';

    const toast: ErrorToast = {
      id: generateId(),
      source: raw.source ?? 'frontend',
      message: raw.message ?? 'Terjadi kesalahan.',
      code: raw.code ?? 'ERROR',
      status: raw.status,
      route: raw.route,
      component: raw.component,
      correlationId: raw.correlationId,
      timestamp: raw.timestamp ?? new Date().toISOString(),
      details: raw.details ?? null,
      dismissed: false,
      expanded: false,
    };

    const visible = toasts.value.filter((t) => !t.dismissed);
    if (visible.length >= MAX_VISIBLE) {
      const oldest = visible[0];
      if (oldest) oldest.dismissed = true;
    }

    toasts.value.unshift(toast);

    if (!critical) {
      setTimeout(() => {
        toast.dismissed = true;
      }, 8000);
    }
  };

  const dismiss = (id: string): void => {
    const t = toasts.value.find((t) => t.id === id);
    if (t) t.dismissed = true;
  };

  const clear = (): void => {
    toasts.value.forEach((t) => {
      t.dismissed = true;
    });
  };

  const visible = computed(() => toasts.value.filter((t) => !t.dismissed));

  return { push, dismiss, clear, visible, toasts };
}

export const errorStore = useErrorStore();
