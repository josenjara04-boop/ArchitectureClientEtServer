import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { api, errors } from '../api'

export default function Login() {
  const [email, setEmail] = useState('test@example.com')
  const [password, setPassword] = useState('password')
  const [error, setError] = useState('')
  const navigate = useNavigate()

  async function submit(e) {
    e.preventDefault()
    const { status, body } = await api('/auth/login', {
      method: 'POST',
      public: true,
      body: JSON.stringify({ email, password }),
    })
    if (status === 200) {
      localStorage.setItem('token', body.data.token)
      navigate('/courses')
    } else {
      setError(errors(body))
    }
  }

  return (
    <div className="auth">
      <div className="auth-card">
        <div className="logo big">🎓</div>
        <h1>Training School</h1>
        <p className="muted">Connectez-vous pour gérer les cours et les inscriptions.</p>
        <form onSubmit={submit} className="stack">
          <label>Email
            <input type="email" value={email} onChange={e => setEmail(e.target.value)} />
          </label>
          <label>Mot de passe
            <input type="password" value={password} onChange={e => setPassword(e.target.value)} />
          </label>
          {error && <div className="alert ko" style={{ margin: 0 }}>{error}</div>}
          <button className="btn-block">Se connecter</button>
        </form>
      </div>
    </div>
  )
}
