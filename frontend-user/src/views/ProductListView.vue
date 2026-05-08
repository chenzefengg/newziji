<script setup lang="ts">
import { computed, onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import ProductCard from "../components/ProductCard.vue";
import { getCategories, getProducts } from "../api/storefront";
import { useCartStore } from "../stores/cart";
import type { Category, Product } from "../types";

const route = useRoute();
const router = useRouter();
const cartStore = useCartStore();

const loading = ref(true);
const errorMessage = ref("");
const products = ref<Product[]>([]);
const categories = ref<Category[]>([]);
const keyword = ref(String(route.query.keyword ?? ""));

const currentKeyword = computed(() => String(route.query.keyword ?? "").trim());

async function fetchCategories() {
  try {
    categories.value = await getCategories();
  } catch {
    categories.value = [];
  }
}

async function fetchProductsByKeyword() {
  loading.value = true;
  errorMessage.value = "";

  try {
    products.value = await getProducts(currentKeyword.value);
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "加载商品失败";
  } finally {
    loading.value = false;
  }
}

function submitSearch() {
  router.push({
    name: "products",
    query: keyword.value.trim() ? { keyword: keyword.value.trim() } : {}
  });
}

function quickFilter(name: string) {
  keyword.value = name;
  submitSearch();
}

function addToCart(product: Product) {
  cartStore.addItem(product, 1);
}

watch(
  () => route.query.keyword,
  (value) => {
    keyword.value = String(value ?? "");
    fetchProductsByKeyword();
  }
);

onMounted(async () => {
  await Promise.all([fetchCategories(), fetchProductsByKeyword()]);
});
</script>

<template>
  <section class="section-block">
    <div class="section-head">
      <div>
        <p class="eyebrow">Catalog</p>
        <h1 class="page-title">商品中心</h1>
      </div>
      <div class="search-shell wide-search">
        <input
          v-model="keyword"
          type="text"
          placeholder="搜索商品名称、分类或活动关键词"
          @keyup.enter="submitSearch"
        />
        <button class="button button-primary button-compact" @click="submitSearch">
          搜索
        </button>
      </div>
    </div>

    <div class="category-filter">
      <button class="chip" :class="{ active: !currentKeyword }" @click="quickFilter('')">
        全部
      </button>
      <button
        v-for="category in categories"
        :key="category.id"
        class="chip"
        :class="{ active: currentKeyword === category.name }"
        @click="quickFilter(category.name)"
      >
        {{ category.name }}
      </button>
    </div>
  </section>

  <section v-if="loading" class="panel-empty">正在加载商品列表...</section>
  <section v-else-if="errorMessage" class="panel-empty panel-error">
    {{ errorMessage }}
  </section>
  <section v-else-if="products.length === 0" class="panel-empty">
    没有搜索到符合条件的商品
  </section>
  <section v-else class="product-grid">
    <ProductCard
      v-for="product in products"
      :key="product.id"
      :product="product"
      @add="addToCart"
    />
  </section>
</template>
