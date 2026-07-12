<template>
  <div class="msg-wrap" :class="{ 'is-self': isSelf, 'is-sys': message.type === 2, 'is-filtered': message.filtered }">
    <div v-if="message.type === 2" class="sys-text">{{ message.content }}</div>
    <template v-else-if="message.filtered">
      <div class="filtered-badge">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><line x1="9" y1="12" x2="15" y2="12"/></svg>
        内容违反规则，已被屏蔽
      </div>
    </template>
    <template v-else>
      <div v-if="!isSelf" class="avatar" :style="{ background: avatarColor }">{{ avatarChar }}</div>
      <div class="bubble" :class="{ 'has-reply': message.reply_to, 'has-image': message.type === 1 }">
        <div v-if="message.reply_to" class="reply-block" @click="reply">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
          <span>回复的消息</span>
        </div>
        <div v-if="!isSelf" class="bubble-name" :style="{ color: avatarColor }">{{ message.nickname }}</div>
        <div v-if="message.type === 0" class="bubble-text">{{ message.content }}</div>
        <div v-else-if="message.type === 1" class="bubble-img">
          <img :src="message.image_url" loading="lazy" alt="图片" @click="preview = true" />
        </div>
        <div class="bubble-time">{{ formatTime(message.created_at) }}</div>
      </div>
      <div v-if="isSelf" class="avatar self-av" :style="{ background: avatarColor }">{{ avatarChar }}</div>
    </template>

    <div v-if="preview" class="img-preview" @click="preview = false">
      <img :src="message.image_url" alt="预览" />
    </div>
  </div>
</template>

<script setup>
import { computed, ref } from 'vue'

const props = defineProps({ message: { type: Object, required: true } })
const emit = defineEmits(['reply'])
const preview = ref(false)

const isSelf = computed(() => {
  const n = localStorage.getItem('anon_nickname')
  return n && props.message.nickname === n
})

const name = computed(() => props.message.nickname || '匿名')

const avatarChar = computed(() => name.value[0])

const avatarColor = computed(() => {
  const colors = ['#4F46E5','#7C3AED','#DB2777','#EA580C','#059669','#0891B2','#2563EB','#D97706']
  let hash = 0
  for (let i = 0; i < name.value.length; i++) hash = name.value.charCodeAt(i) + ((hash << 5) - hash)
  return colors[Math.abs(hash) % colors.length]
})

function formatTime(t) {
  if (!t) return ''
  const d = new Date(t.replace(' ', 'T'))
  return `${String(d.getHours()).padStart(2,'0')}:${String(d.getMinutes()).padStart(2,'0')}`
}

function reply() { emit('reply', props.message) }
</script>

<style scoped>
.msg-wrap {
  display: flex;
  align-items: flex-end;
  gap: 8px;
  animation: fadeInUp 0.25s ease;
  padding: 2px 6px;
}

.msg-wrap.is-self {
  justify-content: flex-end;
}

.msg-wrap.is-sys {
  justify-content: center;
  padding: 4px 0;
}

.msg-wrap.is-filtered {
  justify-content: center;
  padding: 6px 0;
}

.filtered-badge {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 8px 18px;
  background: #FEF2F2;
  border: 1px dashed #FCA5A5;
  border-radius: 8px;
  font-size: 13px;
  color: #DC2626;
}

.sys-text {
  font-size: 12px;
  color: var(--text-muted);
  background: rgba(148,163,184,0.12);
  padding: 4px 16px;
  border-radius: 20px;
  text-align: center;
}

.avatar {
  width: 34px; height: 34px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-size: 14px; font-weight: 700;
  flex-shrink: 0; align-self: flex-end;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.self-av {
  align-self: flex-end;
}

.bubble {
  max-width: 70%;
  padding: 10px 14px 18px;
  background: var(--surface);
  border-radius: 18px 18px 18px 4px;
  box-shadow: var(--shadow-sm);
  position: relative;
  word-break: break-word;
  min-width: 0;
}

.is-self .bubble {
  background: linear-gradient(135deg, #4F46E5 0%, #6366F1 100%);
  color: #fff;
  border-radius: 18px 18px 4px 18px;
  box-shadow: 0 2px 12px rgba(79,70,229,0.25);
}

.bubble.has-image {
  padding: 6px 6px 14px;
}

.bubble-name {
  font-size: 12px; font-weight: 700; margin-bottom: 4px;
}

.bubble-text {
  font-size: 14px; line-height: 1.55;
}

.bubble-img img {
  max-width: 100%; max-height: 200px;
  border-radius: var(--radius); display: block; cursor: pointer;
}

.bubble-time {
  font-size: 10px; color: var(--text-muted);
  position: absolute; bottom: 4px; right: 12px;
  white-space: nowrap;
}

.is-self .bubble-time {
  color: rgba(255,255,255,0.6);
}

.reply-block {
  display: flex; align-items: center; gap: 4px;
  font-size: 11px; color: var(--primary);
  margin-bottom: 6px; padding: 4px 8px;
  background: rgba(79,70,229,0.06);
  border-radius: var(--radius-sm); cursor: pointer;
  border-left: 2px solid var(--primary);
}

.is-self .reply-block {
  color: rgba(255,255,255,0.8);
  background: rgba(255,255,255,0.12);
  border-left-color: rgba(255,255,255,0.4);
}

.img-preview {
  position: fixed; inset: 0; z-index: 300;
  background: rgba(0,0,0,0.85);
  display: flex; align-items: center; justify-content: center;
  padding: 20px;
  animation: fadeIn 0.2s ease;
}

.img-preview img {
  max-width: 90%; max-height: 85vh;
  border-radius: var(--radius); object-fit: contain;
}

@media (max-width: 480px) {
  .bubble { max-width: 80%; }
}
</style>
