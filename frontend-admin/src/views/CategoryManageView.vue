<script setup lang="ts">
import { onMounted, ref } from "vue";
import { getCategories } from "../api/admin";
import type { Category } from "../types";

const loading = ref(true);
const categories = ref<Category[]>([]);

async function loadCategories() {
  loading.value = true;

  try {
    categories.value = await getCategories();
  } catch {
    categories.value = [];
  } finally {
    loading.value = false;
  }
}

onMounted(loadCategories);
</script>

<template>
  <section class="panel-card">
    <div class="panel-head">
      <div>
        <p class="eyebrow">Categories</p>
        <h3>分类管理</h3>
      </div>
    </div>

    <div v-if="loading" class="panel-empty slim">正在加载分类...</div>
    <div v-else-if="categories.length === 0" class="panel-empty slim">暂无分类数据</div>
    <div v-else class="stack-list">
      <div
        v-for="category in categories"
        :key="category.id"
        class="stack-item"
      >
        <div>
          <strong>{{ category.name }}</strong>
          <p>{{ category.description || "暂无分类说明" }}</p>
        </div>
        <div class="stack-right">
          <span>{{ category.slug }}</span>
          <strong>{{ category.product_count || 0 }} 件商品</strong>
        </div>
      </div>
    </div>
  </section>
</template>
