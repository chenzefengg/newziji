<script setup lang="ts">
import { computed, onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import { getProductDetail } from "../api/storefront";
import { useCartStore } from "../stores/cart";
import type { Product } from "../types";
import { formatCurrency, toNumber } from "../utils/format";

const route = useRoute();
const cartStore = useCartStore();
const loading = ref(true);
const errorMessage = ref("");
const quantity = ref(1);
const product = ref<Product | null>(null);

const maxQuantity = computed(() => Math.max(1, toNumber(product.value?.stock)));

async function fetchDetail() {
  loading.value = true;
  errorMessage.value = "";

  try {
    product.value = await getProductDetail(String(route.params.id));
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "加载商品详情失败";
  } finally {
    loading.value = false;
  }
}

function addToCart() {
  if (!product.value) {
    return;
  }

  cartStore.addItem(product.value, quantity.value);
}

onMounted(fetchDetail);
</script>

<template>
  <section v-if="loading" class="panel-empty">正在加载商品详情...</section>
  <section v-else-if="errorMessage" class="panel-empty panel-error">
    {{ errorMessage }}
  </section>
  <section v-else-if="product" class="detail-layout">
    <div class="detail-media-panel">
      <img
        v-if="product.image_url"
        :src="product.image_url"
        :alt="product.name"
      />
      <div v-else class="media-fallback">商品图片</div>
    </div>

    <div class="detail-info-panel">
      <p class="eyebrow">{{ product.category }}</p>
      <h1 class="page-title">{{ product.name }}</h1>
      <p class="detail-copy">{{ product.description }}</p>

      <div class="detail-stats-card">
        <div>
          <span>售价</span>
          <strong>{{ formatCurrency(product.price) }}</strong>
        </div>
        <div>
          <span>库存</span>
          <strong>{{ toNumber(product.stock) }}</strong>
        </div>
      </div>

      <label class="field">
        <span>购买数量</span>
        <input
          v-model.number="quantity"
          type="number"
          min="1"
          :max="maxQuantity"
        />
      </label>

      <div class="hero-actions">
        <button class="button button-primary" @click="addToCart">
          加入购物车
        </button>
        <RouterLink class="button button-secondary" to="/cart">
          立即结算
        </RouterLink>
      </div>
    </div>
  </section>
</template>
