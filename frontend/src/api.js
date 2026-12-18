export async function api(path, opts = {}) {
  const token = localStorage.getItem('token')
  const res = await fetch('/api' + path, {
    ...opts,
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
      ...(token ? { Authorization: 'Bearer ' + token } : {}),
    },
  })
  if (res.status === 401 && !opts.public) {
    localStorage.removeItem('token')
    window.location.href = '/'
  }
  const body = res.status === 204 ? null : await res.json().catch(() => null)
  return { status: res.status, body }
}

export function errors(body) {
  const d = body && body.data
  if (d && typeof d === 'object') return Object.values(d).flat().join(' ')
  return (body && body.message) || 'Erreur'
}
