<template>
  <div class="room-create">
    <input v-model="name" class="input" placeholder="给你的房间取个名字" maxlength="50" @keyup.enter="create" />
    <div class="toggle">
      <label>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        公开房间
      </label>
      <div class="switch" :class="{ on: isPublic }" @click="isPublic = !isPublic">
        <div class="switch-knob"></div>
      </div>
    </div>
    <button class="btn btn-primary btn-full" @click="create" :disabled="!name.trim() || creating">
      <span v-if="creating" class="spinner"></span>
      {{ creating ? '创建中...' : '创建房间' }}
    </button>
    <p v-if="error" class="err">{{ error }}</p>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { createRoom } from '../api/index.js'

const emit = defineEmits(['created'])
const name = ref('')
const isPublic = ref(true)
const creating = ref(false)
const error = ref('')

async function create() {
  if (!name.value.trim()) return
  creating.value = true; error.value = ''
  try { const r = await createRoom(name.value, isPublic.value); emit('created', r) }
  catch (e) { error.value = e.message } finally { creating.value = false }
}
</script>

<style scoped>
.room-create { display: flex; flex-direction: column; gap: 12px; }
.btn-full { width: 100%; }

.toggle {
  display: flex; align-items: center; justify-content: space-between;
}

.toggle label {
  display: flex; align-items: center; gap: 6px;
  font-size: 14px; color: var(--text-secondary);
}

.switch {
  width: 46px; height: 26px; border-radius: 13px;
  background: var(--border); cursor: pointer; transition: all var(--transition);
  position: relative; flex-shrink: 0;
}
.switch.on { background: var(--primary); }
.switch-knob {
  width: 22px; height: 22px; border-radius: 50%;
  background: #fff; position: absolute; top: 2px; left: 2px;
  transition: all var(--transition); box-shadow: 0 1px 3px rgba(0,0,0,0.15);
}
.switch.on .switch-knob { transform: translateX(20px); }

.spinner {
  width: 16px; height: 16px; border: 2px solid rgba(255,255,255,0.4);
  border-top-color: #fff; border-radius: 50%;
  animation: spin 0.6s linear infinite; display: inline-block;
}
@keyframes spin { to { transform: rotate(360deg); } }

.err { color: var(--error); font-size: 13px; }
</style>
