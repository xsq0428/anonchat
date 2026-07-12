export function createPoller(fetchFn, onData, interval = 2000) {
  let timer = null
  let stopped = false

  async function poll() {
    if (stopped) return
    try {
      const data = await fetchFn()
      if (!stopped && data) {
        onData(data)
      }
    } catch (e) {
      // silent fail on poll errors
    }
    if (!stopped) {
      timer = setTimeout(poll, interval)
    }
  }

  function start() {
    stopped = false
    poll()
  }

  function stop() {
    stopped = true
    if (timer) {
      clearTimeout(timer)
      timer = null
    }
  }

  return { start, stop }
}
