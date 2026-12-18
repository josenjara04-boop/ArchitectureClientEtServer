import { BrowserRouter, Routes, Route, Navigate, NavLink } from 'react-router-dom'
import { api } from './api'
import Login from './pages/Login'
import Courses from './pages/Courses'
import Enrollments from './pages/Enrollments'

function Layout({ children }) {
  async function logout(e) {
    e.preventDefault()
    await api('/auth/logout', { method: 'POST' })
    localStorage.removeItem('token')
    window.location.href = '/'
  }
  return (
    <>
      <header>
        <div className="brand">
          <div className="logo">🎓</div>
          <span>Training School</span>
        </div>
        <NavLink to="/courses">Cours</NavLink>
        <NavLink to="/enrollments">Inscriptions</NavLink>
        <span className="grow" />
        <a href="http://127.0.0.1:8000/api/documentation" target="_blank" rel="noreferrer">Swagger</a>
        <a href="#" onClick={logout}>Déconnexion</a>
      </header>
      <main>{children}</main>
    </>
  )
}

function Private({ children }) {
  return localStorage.getItem('token')
    ? <Layout>{children}</Layout>
    : <Navigate to="/" replace />
}

export default function App() {
  return (
    <BrowserRouter>
      <Routes>
        <Route path="/" element={<Login />} />
        <Route path="/courses" element={<Private><Courses /></Private>} />
        <Route path="/enrollments" element={<Private><Enrollments /></Private>} />
        <Route path="*" element={<Navigate to="/" replace />} />
      </Routes>
    </BrowserRouter>
  )
}
