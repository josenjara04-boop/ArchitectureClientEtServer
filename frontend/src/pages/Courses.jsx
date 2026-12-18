import { useEffect, useState } from 'react'
import { api, errors } from '../api'

const empty = { titre: '', duree_heures: '', description: '' }

export default function Courses() {
  const [courses, setCourses] = useState([])
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 })
  const [instructors, setInstructors] = useState([])
  const [page, setPage] = useState(1)
  const [search, setSearch] = useState('')
  const [query, setQuery] = useState('')
  const [form, setForm] = useState(empty)
  const [formateurId, setFormateurId] = useState('')
  const [msg, setMsg] = useState(null)

  async function load() {
    const q = new URLSearchParams({ page, per_page: 5 })
    if (query) q.set('search', query)
    const { body } = await api('/courses?' + q)
    setCourses(body.data)
    setMeta(body.meta)
  }

  useEffect(() => { load() }, [page, query])

  useEffect(() => {
    api('/instructors?per_page=100').then(({ body }) => {
      setInstructors(body.data)
      setFormateurId(body.data[0]?.id ?? '')
    })
  }, [])

  async function create(e) {
    e.preventDefault()
    const payload = {
      titre: form.titre,
      duree_heures: Number(form.duree_heures),
      formateur_id: Number(formateurId),
    }
    if (form.description.trim()) payload.description = form.description
    const { status, body } = await api('/courses', { method: 'POST', body: JSON.stringify(payload) })
    if (status === 201) {
      setMsg({ text: 'Cours créé.', ok: true })
      setForm(empty)
      setPage(1)
      load()
    } else setMsg({ text: errors(body), ok: false })
  }

  async function remove(id) {
    if (!confirm('Supprimer ce cours ?')) return
    const { status, body } = await api('/courses/' + id, { method: 'DELETE' })
    if (status === 204) { setMsg({ text: 'Cours supprimé.', ok: true }); load() }
    else setMsg({ text: errors(body), ok: false })
  }

  async function generate(id) {
    setMsg({ text: 'Génération en cours...', ok: true })
    const { status, body } = await api(`/courses/${id}/generate-description`, { method: 'POST' })
    if (status === 200) {
      setMsg({ text: body.data.generated ? 'Description générée.' : 'La description existe déjà.', ok: true })
      load()
    } else setMsg({ text: errors(body), ok: false })
  }

  return (
    <>
      <h2>Cours</h2>
      {msg && <div className={`alert ${msg.ok ? 'ok' : 'ko'}`}>{msg.text}</div>}

      <div className="card">
        <h3>Nouveau cours</h3>
        <form onSubmit={create}>
          <input placeholder="Titre" required value={form.titre}
                 onChange={e => setForm({ ...form, titre: e.target.value })} />
          <input type="number" min="1" placeholder="Durée (h)" required value={form.duree_heures}
                 onChange={e => setForm({ ...form, duree_heures: e.target.value })} />
          <select value={formateurId} onChange={e => setFormateurId(e.target.value)}>
            {instructors.map(f => <option key={f.id} value={f.id}>{f.prenom} {f.nom}</option>)}
          </select><br />
          <textarea style={{ width: '95%' }} value={form.description}
                    placeholder="Description (laisser vide pour la générer avec l'IA)"
                    onChange={e => setForm({ ...form, description: e.target.value })} /><br />
          <button>Créer</button>
        </form>
      </div>

      <div className="card">
        <input placeholder="Rechercher un titre..." value={search} onChange={e => setSearch(e.target.value)} />
        <button className="light" onClick={() => { setPage(1); setQuery(search.trim()) }}>Rechercher</button>
        <table>
          <thead>
            <tr><th>Titre</th><th>Formateur</th><th>Durée</th><th>Étudiants</th><th>Description</th><th></th></tr>
          </thead>
          <tbody>
            {courses.map(c => (
              <tr key={c.id}>
                <td className="strong">{c.titre}</td>
                <td>{c.formateur.prenom} {c.formateur.nom}</td>
                <td>{c.duree_heures} h</td>
                <td>{c.etudiants_count}</td>
                <td className="desc">{c.description || <span className="muted">aucune</span>}</td>
                <td>
                  <button className="light" onClick={() => generate(c.id)}>IA</button>
                  <button className="danger" onClick={() => remove(c.id)}>Supprimer</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
        <p>
          <button className="light" disabled={page <= 1} onClick={() => setPage(page - 1)}>←</button>
          {' '}Page {meta.current_page}/{meta.last_page} ({meta.total} cours){' '}
          <button className="light" disabled={page >= meta.last_page} onClick={() => setPage(page + 1)}>→</button>
        </p>
      </div>
    </>
  )
}
