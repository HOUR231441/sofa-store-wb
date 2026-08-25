import { useEffect, useState } from 'react'

const API_URL = import.meta.env.VITE_API_URL || ''

export default function App() {
  const [products, setProducts] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  useEffect(() => {
    fetch(`${API_URL}/api/products`)
      .then((response) => {
        if (!response.ok) {
          throw new Error('Could not load products')
        }

        return response.json()
      })
      .then((result) => {
        setProducts(result.data)
        setLoading(false)
      })
      .catch(() => {
        setError('Could not connect to the product API')
        setLoading(false)
      })
  }, [])

const backupImages = [
  'sofa1.png',
  'nero-sectional-sofa-hXreUKec.png',
  'siena-compact-sofa-MwVobrjJ.png',
  'maris-patio-sofa-ukyxLI8T.png',
  'breeze-outdoor-sofa-o7F9DFZx.png',
  'single-sofa-OsdjeOBv.png',
  'outdoor-sofa-QL0hvBni.png',
  'nero-sectional-sofa-gfEYJZ1w.png',
]

function getFallbackImage(product) {
  const index = (product.id - 1) % backupImages.length
  return `${API_URL}/images/${backupImages[index]}`
}

  return (
    <main>
      <header className="navbar">
        <div className="logo">LK SOFA</div>

              <nav>
        <a href="#home">Home</a>
        <a href="#products">Sofas</a>

        <a href={`${API_URL}/cart`}>
          Cart
        </a>

        <a href={`${API_URL}/login`}>
          Login
        </a>

        <a href={`${API_URL}/register`}>
          Register
        </a>

      </nav>
      </header>

      <section className="hero" id="home">
        <p className="eyebrow">LK SOFA COLLECTION</p>

        <h1>Comfort made for your home.</h1>

        <p className="intro">
          Discover our sofa collection, designed for comfort,
          style and everyday living.
        </p>

        <a href="#products" className="shop-button">
          Shop Sofas
        </a>
      </section>

      <section className="products-section" id="products">
        <div className="section-heading">
          <p className="eyebrow">OUR COLLECTION</p>
          <h2>Featured Sofas</h2>
        </div>

        {loading && <p className="message">Loading products...</p>}

        {error && <p className="message">{error}</p>}

        <div className="product-grid">
          {products.map((product) => (
            <article className="product-card" key={product.id}>
              <div className="image-container">
                <img
                  src={`${API_URL}/images/${product.image}`}
                  alt={product.name}
                                  onError={(event) => {
                  event.currentTarget.onerror = null
                  event.currentTarget.src = getFallbackImage(product)
                }}
                />
              </div>

              <div className="product-info">
                <p className="category">
                  {product.category || 'SOFA'}
                </p>

                <h3>{product.name}</h3>

                <p className="description">
                  {product.description || 'Comfortable modern sofa.'}
                </p>

                <div className="product-bottom">
                  <strong>${Number(product.price).toFixed(2)}</strong>

                  <span
                    className={
                      product.stock > 0
                        ? 'stock available'
                        : 'stock unavailable'
                    }
                  >
                    {product.stock > 0
                      ? `${product.stock} in stock`
                      : 'Out of stock'}
                  </span>
                </div>
                <a
                className="buy-button"
                href={`${API_URL}/sofas/${product.slug}`}
              >
                View / Buy
              </a>
              </div>
            </article>
          ))}
        </div>
      </section>
    </main>
  )
}