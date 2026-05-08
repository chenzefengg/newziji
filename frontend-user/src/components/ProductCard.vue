<script setup lang="ts">
import type { Product } from "../types";
import { formatCurrency, toNumber } from "../utils/format";

defineProps<{
  product: Product;
}>();

defineEmits<{
  add: [product: Product];
}>();

const defaultImage = "暂无图片";
</script>

<template>
  <article class="product-card">
    <RouterLink :to="`/products/${product.id}`" class="product-media">
      <img
        v-if="product.image_url"
        :src="product.image_url"
        :alt="product.name"
      />
      <div v-else class="media-fallback">{{ defaultImage }}</div>
    </RouterLink>

    <div class="product-content">
      <span class="product-pill">{{ product.category }}</span>
      <RouterLink :to="`/products/${product.id}`" class="product-title">
        {{ product.name }}
      </RouterLink>
      <p class="product-desc">{{ product.description }}</p>

      <div class="product-meta">
        <strong>{{ formatCurrency(product.price) }}</strong>
        <span>库存 {{ toNumber(product.stock) }}</span>
      </div>

      <button class="button button-primary" @click="$emit('add', product)">
        加入购物车
      </button>
    </div>
  </article>
</template>
