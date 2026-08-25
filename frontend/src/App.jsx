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

  function getFallbackImage(imageName) {
    const match = imageName?.match(/^sofa(\d+)\.png$/)

    if (match) {
      return `${API_URL}/images/sofa-${match[1]}.svg`
    }

    return `${API_URL}/images/sofa-3.svg`
  }

  return (
    <main>
      <header className="navbar">
        <div className="logo">LK SOFA</div>

        <nav>
          <a href="#home">Home</a>
          <a href="#products">Sofas</a>
          <a href="#about">About</a>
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
                    event.currentTarget.src = getFallbackImage(product.image)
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
              </div>
            </article>
          ))}
        </div>
      </section>
    </main>
  )
}