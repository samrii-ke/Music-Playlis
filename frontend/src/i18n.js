import { createI18n } from 'vue-i18n'

const messages = {
  en: {
    welcome: 'Welcome back, Admin',
    overview: 'City-wide overview and realtime activity',
    total_complaints: 'Total complaints',
    solved: 'Solved',
    pending: 'Pending',
    expired: 'Expired',
    next_appointment: 'Next appointment',
    resolution_rate: 'Resolution rate',
    citizen_satisfaction: 'Citizen satisfaction',
    notifications: 'Realtime notifications',
    live: 'Live',
  },
  am: {
    welcome: 'እንኳን በደህና መጣህ አስተዳዳሪ',
    overview: 'የከተማ አጠቃላይ እይታ እና በቀጥታ ክንውን',
    total_complaints: 'ጠቅላላ ጥሪዎች',
    solved: 'የተፈቱ',
    pending: 'በመጠባበቅ ላይ',
    expired: 'ጊዜው ያለፈ',
    next_appointment: 'ቀጣይ ቀጠሮ',
    resolution_rate: 'የመፍትሄ መጠን',
    citizen_satisfaction: 'የዜጎች እርካታ',
    notifications: 'በቀጥታ ማሳወቂያዎች',
    live: 'ቀጥታ',
  }
}

export function setupI18n(app) {
  const i18n = createI18n({
    legacy: false,
    locale: 'en',
    fallbackLocale: 'en',
    messages,
  })
  app.use(i18n)
}
