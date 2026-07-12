<template>
  <div class="chat-area">
    <div v-if="hasMore" class="load-zone">
      <button :disabled="loading" @click="$emit('loadHistory')">
        <span v-if="loading" class="spinner"></span>
        {{ loading ? '加载中...' : '查看更早的消息' }}
      </button>
    </div>
    <div v-if="messages.length === 0" class="empty-state">
      <div class="empty-icon">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
      </div>
      <h3>还没有消息</h3>
      <p>快来发送第一条消息吧</p>
    </div>
    <template v-for="(msg, i) in messages" :key="msg.id">
      <div v-if="showDateSep(msg, messages[i-1])" class="date-sep">
        <span>{{ formatDate(msg.created_at) }}</span>
      </div>
      <MessageBubble :message="msg" @reply="onReply" />
    </template>
  </div>
</template>

<script setup>
import MessageBubble from './MessageBubble.vue'

const props = defineProps({
  messages: { type: Array, default: () => [] },
  hasMore: { type: Boolean, default: false },
  loading: { type: Boolean, default: false },
})

const emit = defineEmits(['loadHistory', 'update:replyTo'])

function onReply(msg) { emit('update:replyTo', msg) }

function showDateSep(curr, prev) {
  if (!prev) return true
  return formatDate(curr.created_at) !== formatDate(prev.created_at)
}

function formatDate(t) {
  if (!t) return ''
  const d = new Date(t.replace(' ', 'T'))
  const now = new Date()
  const today = new Date(now.getFullYear(), now.getMonth(), now.getDate())
  const msgDay = new Date(d.getFullYear(), d.getMonth(), d.getDate())
  const diff = (today - msgDay) / 86400000
  if (diff === 0) return '今天'
  if (diff === 1) return '昨天'
  return `${d.getMonth()+1}月${d.getDate()}日`
}
</script>

<style scoped>
.chat-area {
  flex: 1;
  overflow-y: auto;
  padding: 12px 8px;
  display: flex;
  flex-direction: column;
  scroll-behavior: smooth;
}

.load-zone {
  text-align: center; padding: 10px 0;
}

.load-zone button {
  background: var(--surface); border: 1.5px solid var(--border);
  border-radius: 20px; padding: 6px 20px; font-size: 12px;
  color: var(--text-secondary); cursor: pointer;
  transition: all var(--transition);
  display: inline-flex; align-items: center; gap: 6px;
}

.load-zone button:hover { border-color: var(--primary); color: var(--primary); }
.load-zone button:disabled { opacity: 0.6; cursor: not-allowed; }

.spinner {
  width: 14px; height: 14px; border: 2px solid var(--border);
  border-top-color: var(--primary); border-radius: 50%;
  animation: spin 0.6s linear infinite;
}

@keyframes spin { to { transform: rotate(360deg); } }

.empty-state {
  flex: 1; display: flex; flex-direction: column;
  align-items: center; justify-content: center; gap: 12px;
  color: var(--text-muted);
}

.empty-icon { opacity: 0.3; }
.empty-state h3 { font-size: 16px; color: var(--text-secondary); }
.empty-state p { font-size: 13px; }

.date-sep {
  text-align: center; padding: 8px 0;
  display: flex; align-items: center; gap: 12px;
}

.date-sep::before, .date-sep::after {
  content: ''; flex: 1; height: 1px; background: var(--border);
}

.date-sep span {
  font-size: 12px; color: var(--text-muted);
  background: var(--bg); padding: 2px 12px;
  border-radius: 10px; white-space: nowrap;
}
</style>
