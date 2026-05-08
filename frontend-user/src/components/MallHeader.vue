<script setup lang="ts">
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useCartStore } from "../stores/cart";

const route = useRoute();
const router = useRouter();
const cartStore = useCartStore();
const keyword = ref(String(route.query.keyword ?? ""));

watch(
  () => route.query.keyword,
  (value) => {
    keyword.value = String(value ?? "");
  }
);

const navItems = computed(() => [
  { label: "首页", to: "/" },
  { label: "商品中心", to: "/products" },
  { label: "购物车", to: "/cart" },
  { label: "我的订单", to: "/orders" },
  { label: "个人中心", to: "/profile" }
]);

function submitSearch() {
  router.push({
    name: "products",
    query: keyword.value.trim() ? { keyword: keyword.value.trim() } : {}
  });
}
</script>

<template>
  <header class="mall-header">
    <RouterLink class="brand" to="/">
      <span class="brand-mark">NZ</span>
      <div>
        <strong>Newziji Mall</strong>
        <p>Vue + PHP 全栈商城</p>
      </div>
    </RouterLink>

    <nav class="main-nav">
      <RouterLink
        v-for="item in navItems"
        :key="item.to"
        class="nav-link"
        :to="item.to"
      >
        {{ item.label }}
      </RouterLink>
    </nav>

    <div class="header-actions">
      <div class="search-shell">
        <input
          v-model="keyword"
          type="text"
          placeholder="搜索商品、分类或活动"
          @keyup.enter="submitSearch"
        />
        <button class="button button-primary button-compact" @click="submitSearch">
          搜索
        </button>
      </div>

      <RouterLink class="cart-shortcut" to="/cart">
        购物车
        <span>{{ cartStore.totalCount }}</span>
      </RouterLink>
    </div>
  </header>
</template>
