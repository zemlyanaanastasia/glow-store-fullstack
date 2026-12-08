<script setup>
defineProps({
  cartCount: { type: Number, default: 0 },
  cartOpen: { type: Boolean, default: false }
})
defineEmits(['toggle-cart'])
</script>

<template>
  <header class="site-header">
    <a class="logo" href="#" aria-label="Glow Store — на головну">
      <span class="logo-mark">g.</span>
      <span>glow<span class="logo-light">store</span></span>
    </a>

    <nav class="desktop-nav" aria-label="Головна навігація">
      <a href="#catalog">Каталог</a>
      <a href="#about">Про магазин</a>
      <a href="#footer">Контакти</a>
    </nav>

    <button class="cart-trigger" type="button" @click="$emit('toggle-cart')" :aria-expanded="cartOpen">
      <span class="cart-icon">♧</span>
      <span class="cart-label">Кошик</span>
      <span class="cart-count">{{ cartCount }}</span>
    </button>
  </header>
</template>
