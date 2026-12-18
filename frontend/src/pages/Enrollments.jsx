import { useEffect, useState } from 'react'
import { api, errors } from '../api'

export default function Enrollments() {
  const [rows, setRows] = useState([])
  const [meta, setMeta] = useState({ current_page: 1, last_page: 1, total: 0 })
  const [students, setStudents] = useState([])
  const [courses, setCourses] = useState([])
  const [studentId, setStudentId] = useState('')
  const [courseId, setCourseId] = useState('')
  const [status, setStatus] = useState('')
  const [page, setPage] = useState(1)
  const [msg, setMsg] = useState(null)

  async function load() {
    const q = new URLSearchParams({ page, per_page: 8 })
    if (status) q.set('status', status)
    const { body } = await api('/enrollments?' + q)
    setRows(body.data)
    setMeta(body.meta)
  }

  useEffect(() => { load() }, [page, status])

  useEffect(() => {
    Promise.all([api('/students?per_page=100'), api('/courses?per_page=100')]).then(([s, c]) => {
      setStudents(s.body.data)
      setCourses(c.body.data)
      setStudentId(s.body.data[0]?.id ?? '')
      setCourseId(c.body.data[0]?.id ?? '')
    })
  }, [])

  async function create(e) {
    e.preventDefault()
    const { status: code, body } = await api('/enrollments', {
      method: 'POST',
      body: JSON.stringify({ student_id: Number(studentId), course_id: Number(courseId) }),
    })
    if (code === 201) { setMsg({ text: 'Inscription créée (pending / unpaid).', ok: true }); setPage(1); load() }
    else setMsg({ text: errors(body), ok: false })
  }

  async function remove(id) {
    if (!confirm('Supprimer cette inscription ?')) return
    const { status: code, body } = await api('/enrollments/' + id, { method: 'DELETE' })
    if (code === 204) { setMsg({ text: 'Inscription supprimée.', ok: true }); load() }
    else setMsg({ text: errors(body), ok: false })
  }

  return (
    <>
      <h2>Inscriptions</h2>
      {msg && <div className={`alert ${msg.ok ? 'ok' : 'ko'}`}>{msg.text}</div>}

      <div className="card">
        <h3>Nouvelle inscription</h3>
        <form onSubmit={create}>
          <select value={studentId} onChange={e => setStudentId(e.target.value)}>
            {students.map(s => <option key={s.id} value={s.id}>{s.matricule} - {s.prenom} {s.nom}</option>)}
          </select>
          <select value={courseId} onChange={e => setCourseId(e.target.value)}>
            {courses.map(c => <option key={c.id} value={c.id}>{c.titre}</option>)}
          </select>
          <button>Inscrire</button>
        </form>
      </div>

      <div className="card">
        <select value={status} onChange={e => { setPage(1); setStatus(e.target.value) }}>
          <option value="">Tous les statuts</option>
          <option value="pending">pending</option>
          <option value="active">active</option>
          <option value="cancelled">cancelled</option>
        </select>
        <table>
          <thead>
            <tr><th>Étudiant</th><th>Cours</th><th>Statut</th><th>Paiement</th><th>Date</th><th></th></tr>
          </thead>
          <tbody>
            {rows.map(r => (
              <tr key={r.id}>
                <td>{r.etudiant.prenom} {r.etudiant.nom}</td>
                <td>{r.cours.titre}</td>
                <td><span className={`tag tag-${r.status}`}>{r.status}</span></td>
                <td><span className={`tag tag-${r.payment_status}`}>{r.payment_status}</span></td>
                <td>{String(r.date_inscription).slice(0, 10)}</td>
                <td><button className="danger" onClick={() => remove(r.id)}>Supprimer</button></td>
              </tr>
            ))}
          </tbody>
        </table>
        <p>
          <button className="light" disabled={page <= 1} onClick={() => setPage(page - 1)}>←</button>
          {' '}Page {meta.current_page}/{meta.last_page} ({meta.total}){' '}
          <button className="light" disabled={page >= meta.last_page} onClick={() => setPage(page + 1)}>→</button>
        </p>
      </div>
    </>
  )
}
