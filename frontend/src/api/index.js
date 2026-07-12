const BASE = '/api'

async function request(url, options = {}) {
  const res = await fetch(BASE + url, {
    headers: { 'Content-Type': 'application/json' },
    ...options,
  })
  const data = await res.json()
  if (data.code !== 0) {
    throw new Error(data.message || '请求失败')
  }
  return data.data
}

export function getRooms(page = 1) {
  return request(`/rooms?page=${page}`)
}

export function createRoom(name, isPublic) {
  return request('/rooms', {
    method: 'POST',
    body: JSON.stringify({ name, is_public: isPublic ? 1 : 0 }),
  })
}

export function joinRoom(code) {
  return request('/rooms/join', {
    method: 'POST',
    body: JSON.stringify({ code }),
  })
}

export function getRoom(id) {
  return request(`/rooms/${id}`)
}

export function getMessages(roomId, afterId = null, limit = 50) {
  let url = `/rooms/${roomId}/messages?limit=${limit}`
  if (afterId) url += `&after_id=${afterId}`
  return request(url)
}

export async function sendMessage(roomId, nickname, content, type = 0, replyTo = null) {
  const res = await fetch(BASE + `/rooms/${roomId}/messages`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ nickname, content, type, reply_to: replyTo }),
  })
  const data = await res.json()
  return data
}

export function uploadImage(roomId, nickname, file) {
  const form = new FormData()
  form.append('file', file)
  form.append('room_id', roomId)
  form.append('nickname', nickname)
  return fetch(BASE + '/upload', { method: 'POST', body: form }).then(r => r.json()).then(d => {
    if (d.code !== 0) throw new Error(d.message)
    return d.data
  })
}

export function getBots(roomId) {
  return request(`/rooms/${roomId}/bot`)
}

export function createBot(roomId, name, keywords, action) {
  return request(`/rooms/${roomId}/bot`, {
    method: 'POST',
    body: JSON.stringify({ name, keywords, action }),
  })
}

export function updateBot(roomId, botId, name, keywords, action) {
  return request(`/rooms/${roomId}/bot/${botId}`, {
    method: 'PUT',
    body: JSON.stringify({ name, keywords, action }),
  })
}

export function deleteBot(roomId, botId) {
  return request(`/rooms/${roomId}/bot/${botId}`, { method: 'DELETE' })
}
