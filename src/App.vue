<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import Header from './components/Header.vue'
import ProductCard from './components/ProductCard.vue'
import CartItem from './components/CartItem.vue'
import Footer from './components/Footer.vue'

const products = ref([])
const isLoading = ref(true)
const error = ref('')
const searchQuery = ref('')
const selectedCategory = ref('Усі товари')
const sortOrder = ref('default')
const cart = ref(loadCart())
const isCartOpen = ref(false)
const checkoutMessage = ref('')

const categories = ['Усі товари', 'Очищення', 'Сироватки', 'Креми', 'SPF']

onMounted(async () => {
  try {
    const response = await fetch('http://localhost:8000/api/products.php')
    if (!response.ok) {
      throw new Error(`Products API returned ${response.status}`)
    }

    const data = await response.json()
    if (!Array.isArray(data)) {
      throw new Error('Products API returned an invalid response')
    }

    products.value = data.map(product => ({
      ...product,
      id: Number(product.id),
      price: Number(product.price),
      oldPrice: product.oldPrice === null ? null : Number(product.oldPrice)
    }))
  } catch (requestError) {
    console.error('Failed to load products from API:', requestError)
    error.value = 'Не вдалося завантажити каталог. Перевірте, чи запущено PHP-сервер командою php -S localhost:8000 -t backend.'
  } finally {
    isLoading.value = false
  }
})

function loadCart() {
  try {
    const saved = localStorage.getItem('glow-store-cart')
    return saved ? JSON.parse(saved) : []
  } catch {
    return []
  }
}

const filteredProducts = computed(() => {
  let result = products.value.filter(product => {
    const matchesCategory = selectedCategory.value === 'Усі товари' || product.category === selectedCategory.value
    const matchesSearch = product.name.toLowerCase().includes(searchQuery.value.trim().toLowerCase())
      || product.brand.toLowerCase().includes(searchQuery.value.trim().toLowerCase())
    return matchesCategory && matchesSearch
  })

  if (sortOrder.value === 'cheap') result = [...result].sort((a, b) => a.price - b.price)
  if (sortOrder.value === 'expensive') result = [...result].sort((a, b) => b.price - a.price)
  return result
})

const cartCount = computed(() => cart.value.reduce((sum, item) => sum + item.quantity, 0))
const cartTotal = computed(() => cart.value.reduce((sum, item) => sum + item.price * item.quantity, 0))

watch(cart, (newCart) => {
  localStorage.setItem('glow-store-cart', JSON.stringify(newCart))
}, { deep: true })

function addToCart(product) {
  const existing = cart.value.find(item => item.id === product.id)
  if (existing) existing.quantity += 1
  else cart.value.push({ ...product, quantity: 1 })
  checkoutMessage.value = ''
}

function increaseQuantity(id) {
  const item = cart.value.find(item => item.id === id)
  if (item) item.quantity += 1
}

function decreaseQuantity(id) {
  const item = cart.value.find(item => item.id === id)
  if (!item) return
  if (item.quantity > 1) item.quantity -= 1
  else removeFromCart(id)
}

function removeFromCart(id) {
  cart.value = cart.value.filter(item => item.id !== id)
}

function clearCart() {
  cart.value = []
  checkoutMessage.value = ''
}

function checkout() {
  checkoutMessage.value = 'Дякуємо! Це демонстраційне оформлення замовлення.'
  cart.value = []
}
</script>

<template>
  <div class="app-shell">
    <Header :cart-count="cartCount" :cart-open="isCartOpen" @toggle-cart="isCartOpen = !isCartOpen" />

    <main>
      <section class="hero">
        <div class="hero-copy">
          <p class="eyebrow"><span class="eyebrow-line"></span> K-BEAUTY · DAILY CARE</p>
          <h1>Твоя шкіра.<br><span>Твій ритуал.</span></h1>
          <p class="hero-description">Знайди догляд, який пасує саме тобі. Улюблені засоби корейської косметики — в одному місці.</p>
          <a class="hero-button" href="#catalog">Переглянути каталог <span>↗</span></a>
          <div class="hero-note"><span class="note-dot"></span> Дбайливий догляд починається з малого</div>
        </div>
        <div class="hero-visual">
          <div class="hero-orbit orbit-one"></div>
          <div class="hero-orbit orbit-two"></div>
          <div class="hero-image-card">
            <img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1100&q=90" alt="Засоби для догляду за шкірою">
          </div>
          <div class="floating-label"><span>✳</span><div><strong>Skin first</strong><small>Турбота щодня</small></div></div>
          <div class="hero-number">01 <span>— 08</span></div>
        </div>
      </section>

      <section id="about" class="benefits">
        <div class="benefit"><span class="benefit-icon">✧</span><div><strong>Обраний догляд</strong><small>Засоби на кожен день</small></div></div>
        <div class="benefit"><span class="benefit-icon">♡</span><div><strong>Турбота про шкіру</strong><small>Делікатні формули</small></div></div>
        <div class="benefit"><span class="benefit-icon">⌁</span><div><strong>Простий вибір</strong><small>Усе в одному каталозі</small></div></div>
      </section>

      <section id="catalog" class="catalog-section">
        <div class="section-heading">
          <div>
            <p class="eyebrow"><span class="eyebrow-line"></span> НАША ДОБІРКА</p>
            <h2>Знайди свій <span>glow</span></h2>
            <p class="section-subtitle">Засоби, з яких складається твій щоденний ритуал.</p>
          </div>
          <div class="catalog-count"><strong>{{ filteredProducts.length.toString().padStart(2, '0') }}</strong><span>товарів знайдено</span></div>
        </div>

        <div class="catalog-toolbar">
          <div class="category-list" aria-label="Фільтр за категорією">
            <button
              v-for="category in categories"
              :key="category"
              type="button"
              class="category-chip"
              :class="{ active: selectedCategory === category }"
              @click="selectedCategory = category"
            >{{ category }}</button>
          </div>
          <div class="catalog-controls">
            <label class="search-box">
              <span>⌕</span>
              <input v-model="searchQuery" type="search" placeholder="Знайти засіб..." aria-label="Пошук товару">
            </label>
            <select v-model="sortOrder" class="sort-select" aria-label="Сортування за ціною">
              <option value="default">За замовчуванням</option>
              <option value="cheap">Спочатку дешевші</option>
              <option value="expensive">Спочатку дорожчі</option>
            </select>
          </div>
        </div>

        <div v-if="isLoading" class="empty-results" role="status" aria-live="polite">
          <span class="loading-spinner" aria-hidden="true"></span>
          <h3>Завантажуємо каталог</h3>
          <p>Зачекай, будь ласка.</p>
        </div>
        <div v-else-if="error" class="empty-results" role="alert">
          <span class="empty-symbol">!</span>
          <h3>Каталог недоступний</h3>
          <p>{{ error }}</p>
        </div>
        <div v-else-if="filteredProducts.length" class="product-grid">
          <ProductCard
            v-for="product in filteredProducts"
            :key="product.id"
            :product="product"
            @add-to-cart="addToCart"
          />
        </div>
        <div v-else class="empty-results">
          <span class="empty-symbol">⌕</span>
          <h3>Нічого не знайдено</h3>
          <p>Спробуй змінити пошуковий запит або обрати іншу категорію.</p>
          <button type="button" class="text-button" @click="searchQuery = ''; selectedCategory = 'Усі товари'">Скинути фільтри</button>
        </div>
      </section>

      <section class="newsletter">
        <div><p class="eyebrow">A LITTLE REMINDER</p><h2>Турбота про себе —<br><span>це не розкіш.</span></h2></div>
        <p>Створи власний маленький ритуал, який щодня нагадуватиме: ти варта турботи.</p>
        <a href="#catalog">Обрати догляд <span>↗</span></a>
      </section>
    </main>

    <Footer />

    <Transition name="overlay">
      <div v-if="isCartOpen" class="cart-backdrop" @click.self="isCartOpen = false">
        <aside class="cart-panel" aria-label="Кошик">
          <div class="cart-header">
            <div><p class="eyebrow">ТВОЇ ПОКУПКИ</p><h2>Кошик <span>({{ cartCount }})</span></h2></div>
            <button class="close-cart" type="button" @click="isCartOpen = false" aria-label="Закрити кошик">×</button>
          </div>

          <div v-if="cart.length" class="cart-content">
            <div class="cart-items">
              <CartItem
                v-for="item in cart"
                :key="item.id"
                :item="item"
                @increase="increaseQuantity"
                @decrease="decreaseQuantity"
                @remove="removeFromCart"
              />
            </div>
            <div class="cart-summary">
              <div class="summary-line"><span>Товарів у кошику</span><strong>{{ cartCount }}</strong></div>
              <div class="summary-line total-line"><span>Разом</span><strong>{{ cartTotal.toLocaleString('uk-UA') }} ₴</strong></div>
              <button class="checkout-button" type="button" @click="checkout">Оформити замовлення <span>↗</span></button>
              <button class="clear-cart" type="button" @click="clearCart">Очистити кошик</button>
            </div>
          </div>

          <div v-else class="empty-cart">
            <div class="empty-cart-icon">♡</div>
            <h3>Тут поки порожньо</h3>
            <p>Додай у кошик те, що зробить твій догляд особливим.</p>
            <button class="checkout-button" type="button" @click="isCartOpen = false">До каталогу</button>
          </div>
          <p v-if="checkoutMessage" class="checkout-message">{{ checkoutMessage }}</p>
        </aside>
      </div>
    </Transition>
  </div>
</template>
