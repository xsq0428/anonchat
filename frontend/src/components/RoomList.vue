<template>
  <div class="room-list">
    <div v-if="rooms.length === 0" class="empty">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="9" y1="9" x2="15" y2="9"/><line x1="9" y1="13" x2="13" y2="13"/></svg>
      <span>暂无公开房间，去创建一个吧</span>
    </div>
    <div v-for="room in rooms" :key="room.id" class="room-card" @click="$emit('join', room)">
      <div class="rc-avatar" :style="{ background: roomColor(room.name) }">{{ room.name[0] }}</div>
      <div class="rc-body">
        <div class="rc-name">{{ room.name }}</div>
        <div class="rc-code">#{{ room.code }}</div>
      </div>
      <div class="rc-arrow">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({ rooms: { type: Array, default: () => [] } })
defineEmits(['join'])

function roomColor(name) {
  const colors = ['#4F46E5','#7C3AED','#DB2777','#EA580C','#059669','#0891B2','#2563EB']
  let h = 0
  for (let i = 0; i < (name || '').length; i++) h = name.charCodeAt(i) + ((h << 5) - h)
  return colors[Math.abs(h) % colors.length]
}
</script>

<style scoped>
.room-list { display: flex; flex-direction: column; gap: 8px; }

.empty {
  display: flex; flex-direction: column; align-items: center;
  gap: 10px; padding: 28px 0; color: var(--text-muted); font-size: 13px;
  opacity: 0.6;
}

.room-card {
  display: flex; align-items: center; gap: 12px;
  padding: 12px 14px; background: var(--bg); border-radius: var(--radius);
  cursor: pointer; transition: all var(--transition);
}

.room-card:hover { background: var(--primary-soft); transform: translateY(-1px); box-shadow: var(--shadow-sm); }
.room-card:active { transform: scale(0.985); }

.rc-avatar {
  width: 40px; height: 40px; border-radius: var(--radius);
  display: flex; align-items: center; justify-content: center;
  color: #fff; font-size: 16px; font-weight: 800; flex-shrink: 0;
}

.rc-body { flex: 1; min-width: 0; }
.rc-name { font-size: 14px; font-weight: 600; color: var(--text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.rc-code { font-size: 12px; color: var(--text-muted); font-family: "SF Mono", "Fira Code", monospace; margin-top: 2px; }

.rc-arrow { color: var(--text-muted); flex-shrink: 0; }
</style>
