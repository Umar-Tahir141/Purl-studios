/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */

import axios from 'axios';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

window.Pusher = Pusher;

/**
 * Realtime (Reverb/Echo) is OPTIONAL and must never be able to break the app.
 *
 * Vite inlines import.meta.env.VITE_* at BUILD time. An image built without
 * those variables present therefore compiles to `key: undefined`, and
 * pusher-js throws "You must pass your app key when you instantiate Pusher"
 * from its constructor. That exception aborts this module — and because
 * app.js imports './bootstrap' BEFORE '@hotwired/turbo', Turbo never got to
 * register the <turbo-frame> custom element. Every frame-backed dashboard tab
 * (products, billing, sampling, production, chat, settings) then sat on its
 * loading spinner forever, because assigning frame.src on an unupgraded
 * element does nothing and fires no request.
 *
 * Guarding here means a missing key costs only live updates, not the whole
 * dashboard.
 */
const reverbKey = import.meta.env.VITE_REVERB_APP_KEY;

if (reverbKey) {
    try {
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: reverbKey,
            wsHost: import.meta.env.VITE_REVERB_HOST,
            wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
            wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
            forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
            enabledTransports: ['ws', 'wss'],
        });
    } catch (error) {
        console.error('[bootstrap] Echo failed to initialise — realtime updates disabled.', error);
    }
} else {
    console.warn(
        '[bootstrap] VITE_REVERB_APP_KEY was not set at build time — realtime updates are disabled. ' +
        'Rebuild with --build-arg VITE_REVERB_APP_KEY=<key> to enable live chat.'
    );
}
