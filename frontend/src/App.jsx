import { useEffect, useState } from 'react'

const API_URL = import.meta.env.VITE_API_URL || ''

export default function App() {
  const [apiStatus, setApiStatus] = useState('Connecting...')

  useEffect(() => {
    fetch(`${API_URL}/api/health`)
      .then((response) => {
        if (!response.ok) throw new Error('API request failed')
        return response.json()
      })
      .then(() => setApiStatus('Backend connected'))
      .catch(() => setApiStatus('Backend connection failed'))
  }, [])

  return (
    <main>
      <section className="hero">
        <p className="eyebrow">SOFA STORE</p>

        <h1>Your new React frontend is ready.</h1>

        <p className="intro">
          Build the storefront here and use the Laravel API for products,
          customers, orders, and administration.
        </p>

        <span className="status">{apiStatus}</span>
      </section>
    </main>
  )
}