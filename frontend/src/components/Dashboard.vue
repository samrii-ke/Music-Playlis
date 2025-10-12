<script setup>
import { ref, inject, onMounted } from 'vue'

const notifications = ref([
  { id: 1, text: 'New complaint #C-1023 registered', type: 'info' },
  { id: 2, text: 'Appointment confirmed for case #C-1009', type: 'success' },
])

const metrics = ref({
  totalComplaints: 1750,
  solved: 1120,
  pending: 530,
  expired: 100,
  resolutionRate: 65,
  satisfaction: 7.2,
})
const echo = inject('echo')

onMounted(() => {
  if (echo) {
    echo.channel('complaints').listen('.ComplaintCreated', (payload) => {
      notifications.value.unshift({ id: Date.now(), text: `New complaint ${payload.tracking_id}`, type: 'info' })
      metrics.value.totalComplaints += 1
      metrics.value.pending += 1
    })
    echo.channel('appointments').listen('.AppointmentUpdated', (payload) => {
      notifications.value.unshift({ id: Date.now(), text: `Appointment ${payload.id} ${payload.status}`, type: 'success' })
    })
  }
})
</script>

<template>
  <div class="flex">
    <!-- Sidebar -->
    <aside class="hidden md:flex flex-col w-64 p-4 gap-4">
      <div class="glass-card p-4 flex items-center gap-3">
        <div class="h-10 w-10 rounded-full bg-accent/20 flex items-center justify-center text-accent font-bold">CC</div>
        <div>
          <div class="font-semibold text-slate-800 dark:text-slate-100">CCMASS</div>
          <div class="text-xs text-slate-500">Dessie City</div>
        </div>
      </div>
      <nav class="glass-card p-2">
        <ul class="space-y-1 text-slate-700 dark:text-slate-200">
          <li>
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-accent text-white" href="#">Dashboard</a>
          </li>
          <li>
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/50 dark:hover:bg-slate-700/40" href="#">Complaints</a>
          </li>
          <li>
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/50 dark:hover:bg-slate-700/40" href="#">Appointments</a>
          </li>
          <li>
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/50 dark:hover:bg-slate-700/40" href="#">Reports & Analytics</a>
          </li>
          <li>
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/50 dark:hover:bg-slate-700/40" href="#">Admin</a>
          </li>
        </ul>
      </nav>
    </aside>

    <!-- Main -->
    <main class="flex-1 p-4 md:p-8 space-y-6">
      <!-- Top bar -->
      <div class="flex items-center justify-between">
        <div>
          <h1 class="text-2xl md:text-3xl font-semibold text-slate-800 dark:text-slate-100">{{$t('welcome')}}</h1>
          <p class="text-slate-500">{{$t('overview')}}</p>
        </div>
        <div class="flex items-center gap-2">
          <button class="btn-ghost">Search</button>
          <div class="h-10 w-10 rounded-full bg-accent/20 flex items-center justify-center text-accent font-bold">A</div>
        </div>
      </div>

      <!-- Highlight cards -->
      <section class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-4 gap-4">
        <div class="glass-card p-6">
          <div class="text-slate-500">{{$t('total_complaints')}}</div>
          <div class="text-3xl font-bold text-slate-800 dark:text-slate-100">{{ metrics.totalComplaints.toLocaleString() }}</div>
        </div>
        <div class="glass-card p-6">
          <div class="text-slate-500">{{$t('solved')}}</div>
          <div class="text-3xl font-bold text-emerald-600">{{ metrics.solved.toLocaleString() }}</div>
        </div>
        <div class="glass-card p-6">
          <div class="text-slate-500">{{$t('pending')}}</div>
          <div class="text-3xl font-bold text-amber-500">{{ metrics.pending.toLocaleString() }}</div>
        </div>
        <div class="glass-card p-6">
          <div class="text-slate-500">{{$t('expired')}}</div>
          <div class="text-3xl font-bold text-rose-500">{{ metrics.expired.toLocaleString() }}</div>
        </div>
      </section>

      <!-- Secondary cards -->
      <section class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="glass-card p-6 space-y-3">
          <div class="font-semibold">{{$t('next_appointment')}}</div>
          <div class="flex items-center justify-between">
            <div>
              <div class="text-slate-700 dark:text-slate-200">Citizen: <span class="font-medium">Abebe Kebede</span></div>
              <div class="text-slate-500">Today 02:30 PM · Kebele 04</div>
            </div>
            <button class="btn-primary">View</button>
          </div>
        </div>

        <div class="glass-card p-6 space-y-3">
          <div class="font-semibold">{{$t('resolution_rate')}}</div>
          <div class="text-4xl font-bold text-slate-800 dark:text-slate-100">{{ metrics.resolutionRate }}%</div>
          <div class="w-full h-2 rounded-full bg-slate-200/60 dark:bg-slate-700/60 overflow-hidden">
            <div class="h-full bg-accent" :style="{ width: metrics.resolutionRate + '%' }"></div>
          </div>
        </div>

        <div class="glass-card p-6 space-y-3">
          <div class="font-semibold">{{$t('citizen_satisfaction')}}</div>
          <div class="text-4xl font-bold text-slate-800 dark:text-slate-100">{{ metrics.satisfaction }}</div>
          <p class="text-slate-500">Average rating from feedback</p>
        </div>
      </section>

      <!-- Notifications -->
      <section class="glass-card p-6">
        <div class="flex items-center justify-between mb-3">
          <div class="font-semibold">{{$t('notifications')}}</div>
          <span class="glass-chip">{{$t('live')}}</span>
        </div>
        <ul class="space-y-2">
          <li v-for="n in notifications" :key="n.id" class="flex items-center justify-between">
            <span class="text-slate-700 dark:text-slate-200">{{ n.text }}</span>
            <span class="glass-chip capitalize">{{ n.type }}</span>
          </li>
        </ul>
      </section>
    </main>
  </div>
</template>

<style scoped>
</style>
