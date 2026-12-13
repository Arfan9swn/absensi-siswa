import { useErrorStore } from '@/stores/errorStore';

/**
 * Wraps an Inertia `useForm` instance so that every submit attempt:
 *  - keeps field-level errors working via `form.errors` (Inertia default), and
 *  - pushes a single summary toast per submit attempt when validation fails.
 *
 * Server (non-422) errors and network errors are already intercepted globally
 * via `http.onError` in `app.ts` and turned into toasts by the error store,
 * so this composable only owns the validation summary toast. Identical toasts
 * are de-duplicated by the store within 2s.
 */
export function useFormError<T extends Record<string, unknown>>(form: any) {
  const store = useErrorStore();

  const submit = (url: string, options?: any): void => {
    const userOnFinish = options?.onFinish;
    form.post(url, {
      ...options,
      onFinish: () => {
        const errors = form.errors ?? {};
        if (Object.keys(errors).length > 0) {
          store.push({
            source: 'backend',
            message: 'Data tidak valid. Periksa kembali isian anda.',
            code: 'VALIDATION_ERROR',
            status: 422,
            route: window.location.pathname,
            component: undefined,
            details: errors,
          });
        }
        if (userOnFinish) userOnFinish();
      },
    });
  };

  return {
    submit,
    form,
    errors: form.errors,
    processing: form.processing,
    hasErrors: Object.keys(form.errors ?? {}).length > 0,
  };
}
