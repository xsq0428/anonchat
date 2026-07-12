<template>
  <transition name="toast">
    <div v-if="visible" class="alert-overlay" @click.self="close">
      <div class="alert-card" :class="type">
        <div class="alert-icon">
          <svg v-if="type === 'error'" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
          <svg v-else-if="type === 'success'" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <svg v-else width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <h3>{{ title }}</h3>
        <p>{{ message }}</p>
        <button class="alert-btn" @click="close">{{ buttonText }}</button>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  show: { type: Boolean, default: false },
  title: { type: String, default: '提示' },
  message: { type: String, default: '' },
  type: { type: String, default: 'error' },
  buttonText: { type: String, default: '我知道了' },
  duration: { type: Number, default: 0 },
})

const emit = defineEmits(['update:show', 'close'])
const visible = ref(false)
let timer = null

watch(() => props.show, (v) => {
  visible.value = v
  if (v && props.duration > 0) {
    timer = setTimeout(() => close(), props.duration)
  }
}, { immediate: true })

function close() {
  if (timer) clearTimeout(timer)
  visible.value = false
  emit('update:show', false)
  emit('close')
}
</script>

<style scoped>
.alert-overlay {
  position: fixed; inset: 0; z-index: 500;
  background: rgba(15,23,42,0.5); backdrop-filter: blur(6px);
  display: flex; align-items: center; justify-content: center;
  padding: 20px; animation: fadeIn 0.2s ease;
}

.alert-card {
  background: var(--surface); border-radius: var(--radius-xl);
  padding: 32px 24px 24px; width: 100%; max-width: 340px;
  text-align: center; box-shadow: var(--shadow-lg);
  animation: fadeInUp 0.3s ease;
}

.alert-icon {
  margin-bottom: 16px;
}

.alert-card.error .alert-icon { color: var(--error); }
.alert-card.success .alert-icon { color: var(--success); }
.alert-card.warning .alert-icon { color: var(--warning); }

.alert-card h3 {
  font-size: 17px; font-weight: 700; margin-bottom: 8px; color: var(--text);
}

.alert-card p {
  font-size: 14px; color: var(--text-secondary); line-height: 1.6;
  margin-bottom: 20px;
}

.alert-btn {
  width: 100%; padding: 12px; border: none;
  border-radius: var(--radius); font-size: 15px; font-weight: 600;
  cursor: pointer; transition: all var(--transition);
  color: #fff;
}

.alert-card.error .alert-btn { background: var(--error); }
.alert-card.success .alert-btn { background: var(--success); }
.alert-card.warning .alert-btn { background: var(--warning); }

.alert-btn:hover { opacity: 0.9; }

.toast-enter-active, .toast-leave-active { transition: opacity 0.25s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
</style>
