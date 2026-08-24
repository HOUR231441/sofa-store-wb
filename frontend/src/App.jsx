import { useEffect, useState } from 'react'

export default function App() {
  const [apiStatus, setApiStatus] = useState('Connecting...')

  useEffect(() => {
    fetch('/api/health')
      .then((response) => {
        if (!response.ok) throw new Error('API request failed')
        return response.json()
      })
      .then(() => setApiStatus('Backend connected'))
      .catch(() => setApiStatus('Start Laravel on port 8000'))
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
