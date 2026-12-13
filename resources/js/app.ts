import { createApp, h } from 'vue';
import { createInertiaApp, router, http } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { useErrorStore } from './stores/errorStore';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

const errorStore = useErrorStore();

// ---------------------------------------------------------------------------
// Universal error interception → toast popup
// ---------------------------------------------------------------------------

// HTTP errors (500, 401, 429, 403, network, …) via the built-in Inertia XHR client.
// Form submissions (useForm) go through the same `http` client, so these
// interceptors also cover create/store/update/delete form submissions.
http.onError((error) => {
  const response = error?.response;
  if (response) {
    const data = response.data ?? {};
    const envelope = data.error ?? data;
    errorStore.push({
      source: (envelope?.source as any) ?? 'backend',
      message: envelope?.message ?? 'Terjadi kesalahan pada server.',
      code: envelope?.code ?? 'ERROR',
      status: response.status,
      route: response.url ?? window.location.pathname,
      correlationId: envelope?.correlation_id,
      component: undefined,
    });
  } else {
    errorStore.push({
      source: 'frontend',
      message: 'Tidak dapat terhubung ke server.',
      code: 'NETWORK_ERROR',
      status: 0,
      route: window.location.pathname,
      component: undefined,
    });
  }
});

// Non-422 HTTP exceptions expose the full response object.
http.onHttpException((response) => {
  const data = response.data ?? {};
  const envelope = data.error ?? data;
  errorStore.push({
    source: (envelope?.source as any) ?? 'backend',
    message: envelope?.message ?? 'Terjadi kesalahan pada server.',
    code: envelope?.code ?? 'ERROR',
    status: response.status,
    route: response.url ?? window.location.pathname,
    correlationId: envelope?.correlation_id,
    component: undefined,
  });
});

// Validation errors (422) carried on successful Inertia page visits.
router.on('error', (event: any) => {
  const errors = event?.detail?.errors;
  if (errors && typeof errors === 'object' && Object.keys(errors).length > 0) {
    errorStore.push({
      source: 'backend',
      message: 'Data tidak valid. Periksa kembali isian anda.',
      code: 'VALIDATION_ERROR',
      status: 422,
      route: window.location.pathname,
      component: undefined,
      details: errors,
    });
  }
});

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) =>
        resolvePageComponent(
            [`./Pages/${name}.vue`, `./Pages/${name}/index.vue`],
            import.meta.glob('./Pages/**/*.vue', { eager: true }),
        ).then((page: any) => page.default ?? page),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    withApp: (app) => {
      app.config.errorHandler = (err, instance, info) => {
        errorStore.push({
          source: 'frontend',
          message: err?.message ?? 'Terjadi kesalahan pada antarmuka.',
          code: 'VUE_RUNTIME_ERROR',
          status: undefined,
          route: window.location.pathname,
          component: instance?.type?.name ?? 'Tidak diketahui',
          details: { info },
        });
      };

        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});
