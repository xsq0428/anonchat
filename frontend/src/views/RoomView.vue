<template>
  <div class="room-view">
    <header class="room-top">
      <button class="back-btn" @click="goBack">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
      <div class="room-mid">
        <h2>{{ room?.name || '加载中...' }}</h2>
        <span class="room-sub">
          <span class="dot" :class="room?.is_public ? 'dot-public' : 'dot-private'"></span>
          {{ room?.is_public ? '公开房间' : '私密房间' }}
          <span class="sep">·</span>
          <span class="online">{{ room?.member_count || 0 }} 在线</span>
        </span>
      </div>
      <button class="gear-btn" @click="showSettings = !showSettings">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06A1.65 1.65 0 004.68 15a1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06A1.65 1.65 0 009 4.68a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06A1.65 1.65 0 0019.4 9a1.65 1.65 0 001.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z"/></svg>
      </button>
    </header>

    <ChatArea :messages="messages" :has-more="hasMore" :loading="loadingHistory" @load-history="loadHistory" />

    <div class="input-bar" v-if="nickname">
      <div v-if="replyTo" class="reply-tag">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
        回复 <strong>@{{ replyTo.nickname }}</strong>
        <button class="reply-x" @click="replyTo = null">&times;</button>
      </div>
      <div class="input-row">
        <EmojiPicker @select="insertEmoji" />
        <ImageUpload :room-id="roomId" :nickname="nickname" @uploaded="onImageUploaded" />
        <div class="input-wrap">
          <input ref="textInputEl" v-model="textInput" placeholder="说点什么..." maxlength="5000" @keyup.enter="send" />
        </div>
        <button class="send-btn" @click="send" :disabled="!textInput.trim()" :class="{ active: textInput.trim() }">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
      </div>
    </div>

    <div v-else class="overlay">
      <div class="nick-box">
        <div class="nick-avatar">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <h3>欢迎加入</h3>
        <p>取个昵称开始匿名聊天吧</p>
        <input v-model="tempNickname" class="input" placeholder="你的昵称 (1-20 字)" maxlength="20" @keyup.enter="setNickname" />
        <button class="btn btn-primary nick-btn" @click="setNickname" :disabled="!tempNickname.trim()">进入聊天室</button>
      </div>
    </div>

    <transition name="sheet">
      <div v-if="showSettings" class="settings-sheet" @click.self="showSettings = false">
        <div class="sheet-panel">
          <div class="sheet-handle"></div>
          <div class="sheet-head">
            <h3>房间设置</h3>
            <button class="sheet-close" @click="showSettings = false">&times;</button>
          </div>

          <div class="sheet-section">
            <label>邀请方式</label>
            <div class="copy-row">
              <input :value="inviteText" readonly class="input" ref="inviteInput" />
              <button class="btn btn-copy" @click="copyInvite">复制</button>
            </div>
          </div>

          <div class="sheet-section">
            <label>机器人审核</label>
            <p class="help">添加机器人自动过滤含敏感词的消息</p>
            <div class="bot-add">
              <input v-model="botName" placeholder="机器人名称" class="input" />
              <input v-model="botKeywords" placeholder="敏感词 (逗号分隔)" class="input" />
              <select v-model="botAction" class="input action-select">
                <option :value="0">禁言</option>
                <option :value="1">撤回</option>
                <option :value="2">禁止发送</option>
              </select>
              <button class="btn btn-primary btn-sm" @click="addBot" :disabled="!botName.trim() || !botKeywords.trim()">添加</button>
            </div>
            <div class="bot-items" v-if="bots.length">
              <div v-for="b in bots" :key="b.id" class="bot-row">
                <div class="bot-avatar">{{ b.name[0] }}</div>
                <div class="bot-info">
                  <strong>{{ b.name }}</strong>
                  <span>{{ b.keywords.join(' / ') }}</span>
                </div>
                <span class="bot-action-tag" :class="actionClass(b.action)">{{ actionLabel(b.action) }}</span>
                <button class="bot-del" @click="removeBot(b.id)">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-2 14a2 2 0 01-2 2H9a2 2 0 01-2-2L5 6"/></svg>
                </button>
              </div>
            </div>
            <p v-else class="bot-empty">暂无机器人，添加一个来守护聊天环境</p>
          </div>
        </div>
      </div>
    </transition>

    <AlertCard
      :show="alertShow"
      :title="alertTitle"
      :message="alertMessage"
      :type="alertType"
      @update:show="alertShow = $event"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue'
import { useRouter } from 'vue-router'
import { getRoom, getMessages, sendMessage, getBots, createBot, deleteBot } from '../api/index.js'
import { createPoller } from '../utils/poll.js'
import ChatArea from '../components/ChatArea.vue'
import EmojiPicker from '../components/EmojiPicker.vue'
import ImageUpload from '../components/ImageUpload.vue'
import AlertCard from '../components/AlertCard.vue'

const props = defineProps({ id: String })
const router = useRouter()
const roomId = Number(props.id)
const room = ref(null)
const messages = ref([])
const textInput = ref('')
const textInputEl = ref(null)
const nickname = ref(localStorage.getItem('anon_nickname') || '')
const tempNickname = ref('')
const replyTo = ref(null)
const hasMore = ref(false)
const loadingHistory = ref(false)
const showSettings = ref(false)
const bots = ref([])
const botName = ref('')
const botKeywords = ref('')
const inviteInput = ref(null)
const alertShow = ref(false)
const alertTitle = ref('')
const alertMessage = ref('')
const alertType = ref('error')
const botAction = ref(0)
const lastMsgId = ref(0)
let poller = null

const inviteText = computed(() => {
  if (!room.value) return ''
  return room.value.is_public ? `${window.location.origin}/room/${room.value.id}` : `私密房间邀请码: ${room.value.code}`
})

onMounted(async () => {
  try {
    room.value = await getRoom(roomId)
    await loadMsgs()
    await loadBots()
    startPoll()
  } catch (e) { alert('房间不存在: ' + e.message); router.push('/') }
})

onUnmounted(() => { if (poller) poller.stop() })

async function loadMsgs() {
  const d = await getMessages(roomId, null, 50)
  messages.value = d.list; hasMore.value = d.has_more
  if (d.list.length) lastMsgId.value = d.list.at(-1).id
  scrollBottom()
}

async function loadHistory() {
  if (loadingHistory.value || !messages.value.length) return
  loadingHistory.value = true
  try {
    const firstId = messages.value[0].id
    const d = await getMessages(roomId, null, 50)
    const prev = d.list.filter(m => m.id < firstId)
    messages.value = [...prev, ...messages.value]
    hasMore.value = prev.length >= 50
  } catch (e) { /* */ } finally { loadingHistory.value = false }
}

async function loadBots() { try { bots.value = await getBots(roomId) } catch (e) { /* */ } }

function startPoll() {
  poller = createPoller(() => getMessages(roomId, lastMsgId.value, 50), (d) => {
    if (d.list.length) {
      messages.value = [...messages.value, ...d.list]
      lastMsgId.value = d.list.at(-1).id
      scrollBottom()
    }
  }, 2000)
  poller.start()
}

function scrollBottom() {
  nextTick(() => {
    const el = document.querySelector('.chat-area')
    if (el) el.scrollTop = el.scrollHeight
  })
}

async function send() {
  const c = textInput.value.trim(); if (!c) return
  const rid = replyTo.value?.id || null
  textInput.value = ''; replyTo.value = null
  try {
    const res = await sendMessage(roomId, nickname.value, c, 0, rid)
    if (res.code === 0) {
      messages.value = [...messages.value, res.data]
      lastMsgId.value = res.data.id
      scrollBottom()
    } else if (res.message === 'bot_blocked') {
      const d = res.data
      alertShow.value = true
      alertTitle.value = '消息被拦截'
      alertMessage.value = `机器人「${d.bot_name}」检测到敏感词「${d.keyword}」，消息已被禁止发送`
      alertType.value = 'error'
    } else if (res.code === 403) {
      alertShow.value = true
      alertTitle.value = '禁言中'
      alertMessage.value = res.message
      alertType.value = 'warning'
    } else {
      alertShow.value = true
      alertTitle.value = '发送失败'
      alertMessage.value = res.message
      alertType.value = 'error'
    }
  } catch (e) {
    alertShow.value = true
    alertTitle.value = '网络错误'
    alertMessage.value = e.message
    alertType.value = 'error'
  }
}

function insertEmoji(e) { textInput.value += e; textInputEl.value?.focus() }

async function onImageUploaded(d) { messages.value = [...messages.value, d]; lastMsgId.value = d.id; scrollBottom() }

function setNickname() { const n = tempNickname.value.trim(); if (!n) return; nickname.value = n; localStorage.setItem('anon_nickname', n) }

function goBack() { router.push('/') }

async function copyInvite() {
  try { await navigator.clipboard.writeText(inviteText.value); alert('已复制') } catch { inviteInput.value?.select(); document.execCommand('copy'); alert('已复制') }
}

async function addBot() {
  const n = botName.value.trim(); const k = botKeywords.value.split(',').map(s => s.trim()).filter(Boolean)
  if (!n || !k.length) return
  try { const b = await createBot(roomId, n, k, botAction.value); bots.value.push(b); botName.value = ''; botKeywords.value = ''; botAction.value = 0 } catch (e) { alert(e.message) }
}

function actionLabel(a) {
  if (a === 0) return '禁言'
  if (a === 1) return '撤回'
  return '禁止发送'
}

function actionClass(a) {
  if (a === 0) return 'tag-mute'
  if (a === 1) return 'tag-hide'
  return 'tag-block'
}

async function removeBot(id) {
  if (!confirm('确定移除该机器人？')) return
  try { await deleteBot(roomId, id); bots.value = bots.value.filter(b => b.id !== id) } catch (e) { alert(e.message) }
}
</script>

<style scoped>
.room-view {
  width: 100%;
  height: 100%;
  display: flex;
  flex-direction: column;
  background: var(--bg);
}

.room-top {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 10px 12px;
  background: var(--surface);
  border-bottom: 1px solid var(--border);
  flex-shrink: 0;
  position: relative;
  z-index: 10;
}

.back-btn, .gear-btn {
  width: 36px; height: 36px;
  display: flex; align-items: center; justify-content: center;
  background: none; border: none; border-radius: 50%;
  color: var(--text-secondary); cursor: pointer; transition: all var(--transition);
  flex-shrink: 0;
}
.back-btn:hover, .gear-btn:hover { background: var(--primary-soft); color: var(--primary); }

.room-mid {
  flex: 1; min-width: 0; text-align: center;
}

.room-mid h2 {
  font-size: 15px; font-weight: 700;
  overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
}

.room-sub {
  font-size: 12px; color: var(--text-muted);
  display: flex; align-items: center; justify-content: center; gap: 4px;
  margin-top: 1px;
}

.dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
.dot-public { background: var(--success); }
.dot-private { background: var(--warning); }

.sep { color: var(--border); }
.online { color: var(--success); font-weight: 600; }

.input-bar {
  flex-shrink: 0;
  background: var(--surface);
  border-top: 1px solid var(--border);
  padding: 10px 12px;
}

.reply-tag {
  display: flex; align-items: center; gap: 6px;
  font-size: 12px; color: var(--primary);
  padding: 6px 10px; margin-bottom: 8px;
  background: var(--primary-soft); border-radius: var(--radius-sm);
}

.reply-tag strong { font-weight: 700; }

.reply-x {
  margin-left: auto; background: none; border: none;
  font-size: 18px; cursor: pointer; color: var(--text-muted);
}

.input-row {
  display: flex; align-items: center; gap: 6px;
}

.input-wrap {
  flex: 1; min-width: 0;
}

.input-wrap input {
  width: 100%; padding: 11px 16px;
  border: 1.5px solid var(--border); border-radius: 24px;
  font-size: 14px; outline: none; transition: all var(--transition);
  background: var(--bg);
}

.input-wrap input:focus {
  border-color: var(--primary);
  background: var(--surface);
  box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
}

.send-btn {
  width: 42px; height: 42px;
  display: flex; align-items: center; justify-content: center;
  background: var(--bg); border: none; border-radius: 50%;
  color: var(--text-muted); cursor: pointer; transition: all var(--transition);
  flex-shrink: 0;
}

.send-btn.active {
  background: var(--primary); color: #fff;
  box-shadow: 0 2px 8px rgba(79,70,229,0.3);
}

.send-btn:disabled { cursor: not-allowed; }

.overlay {
  position: fixed; inset: 0; z-index: 100;
  background: rgba(15,23,42,0.5); backdrop-filter: blur(4px);
  display: flex; align-items: center; justify-content: center;
  padding: 20px;
}

.nick-box {
  background: var(--surface); border-radius: var(--radius-xl);
  padding: 36px 28px 28px; width: 100%; max-width: 340px;
  text-align: center; box-shadow: var(--shadow-lg);
  animation: fadeInUp 0.3s ease;
}

.nick-avatar {
  width: 64px; height: 64px; border-radius: 50%;
  background: var(--primary-soft); color: var(--primary);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 16px;
}

.nick-box h3 { font-size: 20px; margin-bottom: 6px; }
.nick-box p { font-size: 13px; color: var(--text-muted); margin-bottom: 20px; }
.nick-btn { width: 100%; margin-top: 14px; }

.settings-sheet {
  position: fixed; inset: 0; z-index: 200;
  background: rgba(15,23,42,0.5);
  display: flex; align-items: flex-end; justify-content: center;
}

.sheet-panel {
  background: var(--surface);
  border-radius: var(--radius-xl) var(--radius-xl) 0 0;
  width: 100%; max-width: 500px; max-height: 75vh;
  overflow-y: auto; padding: 6px 20px 28px;
  animation: slideUp 0.3s ease;
}

.sheet-handle {
  width: 36px; height: 4px; border-radius: 2px;
  background: var(--border); margin: 10px auto 14px;
}

.sheet-head {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 20px;
}

.sheet-head h3 { font-size: 18px; font-weight: 700; }
.sheet-close { background: none; border: none; font-size: 28px; cursor: pointer; color: var(--text-muted); }

.sheet-section { margin-bottom: 22px; }

.sheet-section label { font-size: 13px; font-weight: 600; color: var(--text); display: block; margin-bottom: 6px; }

.help { font-size: 12px; color: var(--text-muted); margin-bottom: 10px; }

.copy-row { display: flex; gap: 8px; }
.copy-row .input { flex: 1; font-size: 13px; }
.btn-copy {
  padding: 8px 16px; background: var(--bg); border: 1.5px solid var(--border);
  border-radius: var(--radius); font-size: 13px; font-weight: 600;
  cursor: pointer; flex-shrink: 0; transition: all var(--transition);
}
.btn-copy:hover { background: var(--primary-soft); border-color: var(--primary); color: var(--primary); }

.bot-add { display: flex; gap: 6px; margin-bottom: 12px; flex-wrap: wrap; }
.bot-add .input { flex: 1; min-width: 100px; }
.action-select { flex: 0.5 !important; min-width: 80px !important; cursor: pointer; }
.btn-sm { padding: 8px 14px; font-size: 13px; flex-shrink: 0; }

.bot-items { display: flex; flex-direction: column; gap: 8px; }

.bot-row {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 12px; background: var(--bg); border-radius: var(--radius);
}

.bot-action-tag {
  font-size: 11px; font-weight: 700; padding: 3px 10px;
  border-radius: 20px; flex-shrink: 0;
}
.tag-mute { background: #FEF3C7; color: #D97706; }
.tag-hide { background: #DBEAFE; color: #2563EB; }
.tag-block { background: #FEE2E2; color: #DC2626; }

.bot-avatar {
  width: 36px; height: 36px; border-radius: 50%;
  background: var(--primary); color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-size: 14px; font-weight: 700; flex-shrink: 0;
}

.bot-info { flex: 1; min-width: 0; }
.bot-info strong { display: block; font-size: 13px; color: var(--text); }
.bot-info span { display: block; font-size: 11px; color: var(--text-muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

.bot-del {
  background: none; border: none; color: var(--text-muted); cursor: pointer;
  padding: 6px; border-radius: 50%; transition: all var(--transition); flex-shrink: 0;
}
.bot-del:hover { background: rgba(239,68,68,0.1); color: var(--error); }

.bot-empty { font-size: 13px; color: var(--text-muted); text-align: center; padding: 20px 0; }

.sheet-enter-active, .sheet-leave-active { transition: opacity 0.25s ease; }
.sheet-enter-from, .sheet-leave-to { opacity: 0; }

@media (min-width: 768px) {
  .room-view {
    max-width: 800px; margin: 0 auto;
    border-left: 1px solid var(--border); border-right: 1px solid var(--border);
  }
}
</style>
