<script setup lang="ts">
import { computed } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth";

const route = useRoute();
const router = useRouter();
const authStore = useAuthStore();

const menuItems = computed(() => [
  { label: "仪表盘", to: "/" },
  { label: "商品管理", to: "/products" },
  { label: "分类管理", to: "/categories" },
  { label: "订单管理", to: "/orders" },
  { label: "用户管理", to: "/users" },
  { label: "系统设置", to: "/settings" }
]);

async function handleLogout() {
  await authStore.signOut();
  router.push({ name: "login" });
}
</script>

<template>
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div>
        <p class="eyebrow">Admin Console</p>
        <h1>Newziji 商城后台</h1>
        <p class="sidebar-copy">
          当前版本已接入 PHP 商品接口、后台登录和订单概览，适合作为后续商城后台的基础骨架。
        </p>
      </div>

      <nav class="sidebar-nav">
        <RouterLink
          v-for="item in menuItems"
          :key="item.to"
          class="sidebar-link"
          :class="{ active: route.path === item.to }"
          :to="item.to"
        >
          {{ item.label }}
        </RouterLink>
      </nav>

      <div class="sidebar-user">
        <span>当前账号</span>
        <strong>{{ authStore.user?.username || "管理员" }}</strong>
      </div>
    </aside>

    <div class="admin-main">
      <header class="admin-topbar">
        <div>
          <p class="eyebrow">Mall Backend</p>
          <h2>商城后台管理中心</h2>
        </div>
        <button class="button button-secondary" @click="handleLogout">
          退出登录
        </button>
      </header>

      <main class="admin-page">
        <RouterView />
      </main>
    </div>
  </div>
</template>
