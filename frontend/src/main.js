import { createApp, provide, h } from 'vue'
import './style.css'
import App from './App.vue'
import { createEcho } from './lib/realtime'
import { setupI18n } from './i18n'

const app = createApp({
  setup() {
    const echo = createEcho()
    provide('echo', echo)
    return () => h(App)
  }
})

setupI18n(app)
app.mount('#app')
