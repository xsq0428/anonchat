<template>
  <div class="img-upload">
    <input ref="fileInput" type="file" accept="image/jpeg,image/png,image/gif,image/webp" hidden @change="onFile" />
    <button class="trig" @click="$refs.fileInput.click()" title="发送图片" :disabled="uploading">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
    </button>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { uploadImage } from '../api/index.js'

const props = defineProps({ roomId: Number, nickname: String })
const emit = defineEmits(['uploaded'])
const uploading = ref(false)

async function onFile(e) {
  const f = e.target.files[0]; if (!f) return
  if (f.size > 5242880) { alert('图片不能超过 5MB'); e.target.value = ''; return }
  if (uploading.value) return
  uploading.value = true
  try { const d = await uploadImage(props.roomId, props.nickname, f); emit('uploaded', d) }
  catch (err) { alert('上传失败: ' + err.message) }
  finally { uploading.value = false; e.target.value = '' }
}
</script>

<style scoped>
.img-upload { flex-shrink: 0; }

.trig {
  width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
  background: none; border: none; border-radius: 50%; color: var(--text-muted);
  cursor: pointer; transition: all var(--transition);
}
.trig:hover { background: var(--primary-soft); color: var(--primary); }
.trig:disabled { opacity: 0.4; cursor: not-allowed; }
</style>
