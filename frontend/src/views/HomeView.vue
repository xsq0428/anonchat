<template>
  <div class="home">
    <header class="hero">
      <div class="hero-bg"></div>
      <div class="hero-content">
        <div class="logo-icon">
          <svg viewBox="0 0 48 48" fill="none"><rect width="48" height="48" rx="14" fill="rgba(255,255,255,0.2)"/><path d="M14 20a2 2 0 012-2h4a2 2 0 012 2v10a2 2 0 01-2 2h-4a2 2 0 01-2-2V20zM24 14a2 2 0 012-2h4a2 2 0 012 2v16a2 2 0 01-2 2h-4a2 2 0 01-2-2V14zM34 18a2 2 0 012-2h4a2 2 0 012 2v12a2 2 0 01-2 2h-4a2 2 0 01-2-2V18z" fill="#fff"/></svg>
        </div>
        <h1>匿名聊天室</h1>
        <p>无需注册，即刻畅聊。保护你的隐私，释放你的表达。</p>
      </div>
    </header>

    <div class="content">
      <div class="card">
        <div class="card-header">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4-4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
          <span>公开房间</span>
          <span v-if="rooms.length" class="badge">{{ rooms.length }}</span>
        </div>
        <RoomList :rooms="rooms" @join="goRoom" />

        <div class="divider"></div>
        <div class="card-subtitle">加入私密房间</div>
        <div class="join-row">
          <input v-model="inviteCode" placeholder="6 位邀请码" maxlength="6" class="input" @keyup.enter="joinByCode" />
          <button class="btn btn-primary" @click="joinByCode">加入</button>
        </div>
        <p v-if="joinError" class="error-msg">{{ joinError }}</p>
      </div>

      <div class="card">
        <div class="card-header">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
          <span>创建新房间</span>
        </div>
        <RoomCreate @created="goRoom" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { getRooms, joinRoom } from '../api/index.js'
import RoomList from '../components/RoomList.vue'
import RoomCreate from '../components/RoomCreate.vue'

const router = useRouter()
const rooms = ref([])
const inviteCode = ref('')
const joinError = ref('')

onMounted(async () => {
  try { const d = await getRooms(1); rooms.value = d.list } catch (e) { /* */ }
})

function goRoom(room) { router.push({ name: 'room', params: { id: room.id } }) }

async function joinByCode() {
  joinError.value = ''
  const c = inviteCode.value.trim()
  if (c.length !== 6) { joinError.value = '邀请码为 6 位字符'; return }
  try { const r = await joinRoom(c); goRoom(r) } catch (e) { joinError.value = e.message }
}
</script>

<style scoped>
.home {
  width: 100%;
  height: 100%;
  display: flex;
  flex-direction: column;
  background: var(--bg);
  overflow-y: auto;
}

.hero {
  position: relative;
  padding: 40px 20px 48px;
  overflow: hidden;
  flex-shrink: 0;
}

.hero-bg {
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 40%, #A855F7 100%);
}

.hero-bg::after {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(ellipse 80% 60% at 30% 20%, rgba(255,255,255,0.12) 0%, transparent 60%),
              radial-gradient(ellipse 40% 50% at 70% 80%, rgba(255,255,255,0.08) 0%, transparent 50%);
}

.hero-content {
  position: relative;
  text-align: center;
  color: #fff;
}

.logo-icon {
  width: 52px;
  height: 52px;
  margin: 0 auto 14px;
  animation: fadeInUp 0.6s ease;
}

.logo-icon svg { width: 100%; height: 100%; }

.hero h1 {
  font-size: 26px;
  font-weight: 800;
  letter-spacing: -0.5px;
  margin-bottom: 10px;
  animation: fadeInUp 0.6s ease 0.1s both;
}

.hero p {
  font-size: 14px;
  opacity: 0.85;
  line-height: 1.6;
  max-width: 300px;
  margin: 0 auto;
  animation: fadeInUp 0.6s ease 0.2s both;
}

.content {
  flex: 1;
  padding: 0 16px 24px;
  margin-top: -20px;
  position: relative;
  display: flex;
  flex-direction: column;
  gap: 14px;
  max-width: 640px;
  width: 100%;
  margin-left: auto;
  margin-right: auto;
}

.card {
  background: var(--surface);
  border-radius: var(--radius-lg);
  padding: 20px;
  box-shadow: var(--shadow);
  animation: fadeInUp 0.5s ease both;
}

.card:nth-child(2) { animation-delay: 0.1s; }

.card-header {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 15px;
  font-weight: 700;
  color: var(--text);
  margin-bottom: 14px;
}

.card-header svg { color: var(--primary); flex-shrink: 0; }

.badge {
  margin-left: auto;
  background: var(--primary-light);
  color: var(--primary);
  font-size: 12px;
  font-weight: 700;
  padding: 2px 10px;
  border-radius: 20px;
}

.divider {
  height: 1px;
  background: var(--border);
  margin: 16px 0;
}

.card-subtitle {
  font-size: 13px;
  font-weight: 600;
  color: var(--text-secondary);
  margin-bottom: 10px;
}

.join-row {
  display: flex;
  gap: 8px;
}

.join-row .input { flex: 1; }
.join-row .btn { flex-shrink: 0; }

.error-msg {
  color: var(--error);
  font-size: 13px;
  margin-top: 8px;
}

@media (min-width: 768px) {
  .content {
    flex-direction: row;
    align-items: flex-start;
    gap: 16px;
    max-width: 840px;
    padding: 0 20px 32px;
  }

  .card { flex: 1; min-width: 0; }

  .hero {
    padding: 56px 20px 60px;
  }

  .hero h1 { font-size: 34px; }
}
</style>
