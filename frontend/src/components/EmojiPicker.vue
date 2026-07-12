<template>
  <div class="emoji-wrap" v-click-outside="close">
    <button class="trig" @click="open = !open" title="表情">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"/></svg>
    </button>
    <transition name="pop">
      <div v-if="open" class="panel">
        <button v-for="e in emojis" :key="e" class="e-btn" @click="pick(e)">{{ e }}</button>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref } from 'vue'
const emit = defineEmits(['select'])
const open = ref(false)

const emojis = ['😀','😂','🤣','😊','😍','🥰','😎','🥳','😢','😡','👍','👎','🙏','💪','🎉','❤️','🔥','⭐','✅','❌','🤔','😅','😱','🥺','👋','🤝','🎂','☕','😴','🤗','🤩','😇']

function pick(e) { emit('select', e); open.value = false }
function close() { open.value = false }

const vClickOutside = {
  mounted(el, b) { el.__out = (e) => { if (!el.contains(e.target)) b.value() }; document.addEventListener('click', el.__out) },
  unmounted(el) { document.removeEventListener('click', el.__out) },
}
</script>

<style scoped>
.emoji-wrap { position: relative; flex-shrink: 0; }

.trig {
  width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
  background: none; border: none; border-radius: 50%; color: var(--text-muted);
  cursor: pointer; transition: all var(--transition);
}
.trig:hover { background: var(--primary-soft); color: var(--primary); }

.panel {
  position: absolute; bottom: 50px; left: -6px;
  background: var(--surface); border-radius: var(--radius-lg);
  box-shadow: var(--shadow-lg); padding: 10px;
  display: grid; grid-template-columns: repeat(8, 1fr); gap: 2px;
  z-index: 50; width: 304px; border: 1px solid var(--border);
  overflow: hidden;
}

.e-btn {
  aspect-ratio: 1; width: 100%;
  display: flex; align-items: center; justify-content: center;
  background: none; border: none; font-size: 18px; cursor: pointer;
  border-radius: var(--radius-sm); transition: all var(--transition);
  overflow: hidden; min-width: 0;
}

@media (max-width: 380px) {
  .panel { width: 264px; grid-template-columns: repeat(7, 1fr); }
}
</style>
