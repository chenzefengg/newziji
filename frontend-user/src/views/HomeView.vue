<script setup lang="ts">
import { computed, onMounted, ref } from "vue";
import { useRouter } from "vue-router";
import ProductCard from "../components/ProductCard.vue";
import { getStorefront } from "../api/storefront";
import { useCartStore } from "../stores/cart";
import type { StorefrontResponse, Product } from "../types";

const router = useRouter();
const cartStore = useCartStore();
const loading = ref(true);
const errorMessage = ref("");
const storefront = ref<StorefrontResponse | null>(null);

const banners = computed(() => storefront.value?.banners ?? []);
const categories = computed(() => storefront.value?.categories ?? []);
const featuredProducts = computed(() => storefront.value?.featuredProducts ?? []);
const hotProducts = computed(() => storefront.value?.hotProducts ?? []);
const highlights = computed(() => storefront.value?.highlights ?? []);

async function fetchStorefront() {
  loading.value = true;
  errorMessage.value = "";

  try {
    storefront.value = await getStorefront();
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "加载商城首页失败";
  } finally {
    loading.value = false;
  }
}

function addToCart(product: Product) {
  cartStore.addItem(product, 1);
}

function openCategory(name: string) {
  router.push({
    name: "products",
    query: { keyword: name }
  });
}

onMounted(fetchStorefront);
</script>

<template>
  <section class="hero-grid">
    <div class="hero-banner">
      <p class="eyebrow">Mall Rebuild</p>
      <h1>让这个项目从商品管理系统升级成更完整的商城</h1>
      <p class="hero-copy">
        当前版本已经具备用户端主链路：商品浏览、详情查看、购物车、下单演示、订单中心和个人中心。
      </p>
      <div class="hero-actions">
        <RouterLink class="button button-primary" to="/products">
          进入商品中心
        </RouterLink>
        <RouterLink class="button button-secondary" to="/orders">
          查看订单演示
        </RouterLink>
      </div>
    </div>

    <div class="hero-aside">
      <article
        v-for="card in highlights"
        :key="card.id"
        class="highlight-card"
      >
        <p>{{ card.title }}</p>
        <strong>{{ card.value }}</strong>
        <span>{{ card.description }}</span>
      </article>
    </div>
  </section>

  <section v-if="loading" class="panel-empty">正在加载商城首页...</section>
  <section v-else-if="errorMessage" class="panel-empty panel-error">
    {{ errorMessage }}
  </section>

  <template v-else>
    <section class="banners-row">
      <article
        v-for="banner in banners"
        :key="banner.id"
        class="banner-card"
      >
        <p class="eyebrow">{{ banner.subtitle }}</p>
        <h2>{{ banner.title }}</h2>
        <RouterLink class="text-link" :to="banner.link">
          {{ banner.cta }}
        </RouterLink>
      </article>
    </section>

    <section class="section-block">
      <div class="section-head">
        <div>
          <p class="eyebrow">Categories</p>
          <h2>商城分类入口</h2>
        </div>
        <RouterLink class="text-link" to="/products">查看全部商品</RouterLink>
      </div>

      <div class="category-grid">
        <button
          v-for="category in categories"
          :key="category.id"
          class="category-card"
          @click="openCategory(category.name)"
        >
          <strong>{{ category.name }}</strong>
          <p>{{ category.description }}</p>
          <span>{{ category.product_count || 0 }} 件商品</span>
        </button>
      </div>
    </section>

    <section class="section-block">
      <div class="section-head">
        <div>
          <p class="eyebrow">Featured</p>
          <h2>主推商品</h2>
        </div>
      </div>

      <div class="product-grid">
        <ProductCard
          v-for="product in featuredProducts"
          :key="product.id"
          :product="product"
          @add="addToCart"
        />
      </div>
    </section>

    <section class="section-block">
      <div class="section-head">
        <div>
          <p class="eyebrow">Hot Sale</p>
          <h2>热卖推荐</h2>
        </div>
      </div>

      <div class="product-grid">
        <ProductCard
          v-for="product in hotProducts"
          :key="product.id"
          :product="product"
          @add="addToCart"
        />
      </div>
    </section>
  </template>
</template>
