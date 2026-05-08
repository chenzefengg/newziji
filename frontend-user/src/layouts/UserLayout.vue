<template>
  <div class="user-shell">
    <MallHeader />
    <main class="page-shell">
      <RouterView />
    </main>
    <footer class="mall-footer">
      <div>
        <strong>Newziji Mall</strong>
        <p>当前版本已经接入 PHP 商品接口，并补齐了商城前端主链路。</p>
      </div>
      <div class="footer-tags">
        <span>商品浏览</span>
        <span>购物车</span>
        <span>下单演示</span>
        <span>订单中心</span>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
import { RouterView } from "vue-router";
import MallHeader from "../components/MallHeader.vue";
</script>
