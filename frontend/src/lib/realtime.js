import Echo from 'laravel-echo'

// Pusher-compatible client via Reverb
import Pusher from 'pusher-js'

export function createEcho(baseUrl) {
  window.Pusher = Pusher
  const wsHost = (import.meta.env.VITE_REVERB_HOST || 'localhost')
  const wsPort = Number(import.meta.env.VITE_REVERB_PORT || 8080)
  const wsScheme = import.meta.env.VITE_REVERB_SCHEME || 'http'
  const appKey = import.meta.env.VITE_REVERB_APP_KEY || 'local'

  return new Echo({
    broadcaster: 'pusher',
    key: appKey,
    wsHost,
    wsPort,
    wssPort: wsPort,
    forceTLS: wsScheme === 'https',
    disableStats: true,
    enabledTransports: ['ws', 'wss'],
  })
}
