<script setup lang="ts">
import { computed, onMounted, reactive, ref } from "vue";
import {
  createProduct,
  deleteProduct,
  getProducts,
  updateProduct
} from "../api/admin";
import type { Product } from "../types";
import { formatCurrency } from "../utils/format";

const loading = ref(true);
const saving = ref(false);
const errorMessage = ref("");
const successMessage = ref("");
const keyword = ref("");
const products = ref<Product[]>([]);
const editingId = ref<number | null>(null);
const selectedImage = ref<File | null>(null);

const form = reactive({
  name: "",
  category: "",
  price: "0",
  stock: "0",
  description: "",
  image_url: ""
});

const formTitle = computed(() =>
  editingId.value ? `编辑商品 #${editingId.value}` : "新增商品"
);

async function loadProducts() {
  loading.value = true;
  errorMessage.value = "";

  try {
    products.value = await getProducts(keyword.value.trim());
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "加载商品失败";
  } finally {
    loading.value = false;
  }
}

function resetForm() {
  editingId.value = null;
  selectedImage.value = null;
  form.name = "";
  form.category = "";
  form.price = "0";
  form.stock = "0";
  form.description = "";
  form.image_url = "";
}

function startEdit(product: Product) {
  editingId.value = product.id;
  selectedImage.value = null;
  form.name = product.name;
  form.category = product.category;
  form.price = String(product.price);
  form.stock = String(product.stock);
  form.description = product.description;
  form.image_url = product.image_url || "";
  successMessage.value = "";
  errorMessage.value = "";
}

function handleImageChange(event: Event) {
  const target = event.target as HTMLInputElement;
  selectedImage.value = target.files?.[0] ?? null;
}

function buildFormData() {
  const payload = new FormData();
  payload.append("name", form.name.trim());
  payload.append("category", form.category.trim());
  payload.append("price", form.price);
  payload.append("stock", form.stock);
  payload.append("description", form.description.trim());
  payload.append("image_url", form.image_url.trim());

  if (selectedImage.value) {
    payload.append("image", selectedImage.value);
  }

  return payload;
}

async function submitForm() {
  saving.value = true;
  errorMessage.value = "";
  successMessage.value = "";

  try {
    if (editingId.value) {
      await updateProduct(editingId.value, buildFormData());
      successMessage.value = "商品更新成功";
    } else {
      await createProduct(buildFormData());
      successMessage.value = "商品创建成功";
    }

    resetForm();
    await loadProducts();
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "保存商品失败";
  } finally {
    saving.value = false;
  }
}

async function removeProduct(id: number) {
  const confirmed = window.confirm(`确定要删除商品 #${id} 吗？`);
  if (!confirmed) {
    return;
  }

  errorMessage.value = "";
  successMessage.value = "";

  try {
    await deleteProduct(id);
    successMessage.value = "商品删除成功";
    if (editingId.value === id) {
      resetForm();
    }
    await loadProducts();
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "删除商品失败";
  }
}

onMounted(loadProducts);
</script>

<template>
  <section class="admin-grid wide">
    <article class="panel-card">
      <div class="panel-head">
        <div>
          <p class="eyebrow">Products</p>
          <h3>商品列表</h3>
        </div>

        <div class="toolbar">
          <input
            v-model="keyword"
            type="text"
            placeholder="搜索商品名称或分类"
            @keyup.enter="loadProducts"
          />
          <button class="button button-secondary" @click="loadProducts">搜索</button>
          <button class="button button-secondary" @click="resetForm">重置表单</button>
        </div>
      </div>

      <div v-if="loading" class="panel-empty slim">正在加载商品列表...</div>
      <div v-else-if="products.length === 0" class="panel-empty slim">暂无商品数据</div>
      <div v-else class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>商品名称</th>
              <th>分类</th>
              <th>价格</th>
              <th>库存</th>
              <th>图片</th>
              <th>操作</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in products" :key="product.id">
              <td>#{{ product.id }}</td>
              <td>{{ product.name }}</td>
              <td>{{ product.category }}</td>
              <td>{{ formatCurrency(product.price) }}</td>
              <td>{{ product.stock }}</td>
              <td>{{ product.image_url ? "已上传" : "暂无" }}</td>
              <td class="actions-cell">
                <button class="table-button" @click="startEdit(product)">编辑</button>
                <button class="table-button danger" @click="removeProduct(product.id)">
                  删除
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </article>

    <article class="panel-card">
      <div class="panel-head">
        <div>
          <p class="eyebrow">Editor</p>
          <h3>{{ formTitle }}</h3>
        </div>
      </div>

      <div class="form-grid">
        <label class="field">
          <span>商品名称</span>
          <input v-model="form.name" type="text" />
        </label>
        <label class="field">
          <span>商品分类</span>
          <input v-model="form.category" type="text" />
        </label>
        <label class="field">
          <span>商品价格</span>
          <input v-model="form.price" type="number" min="0" step="0.01" />
        </label>
        <label class="field">
          <span>库存数量</span>
          <input v-model="form.stock" type="number" min="0" step="1" />
        </label>
        <label class="field full-row">
          <span>商品描述</span>
          <textarea v-model="form.description" rows="5" />
        </label>
        <label class="field">
          <span>保留原图地址</span>
          <input v-model="form.image_url" type="text" placeholder="/uploads/example.jpg" />
        </label>
        <label class="field">
          <span>上传新图片</span>
          <input type="file" accept="image/*" @change="handleImageChange" />
        </label>
      </div>

      <div class="button-row">
        <button class="button button-primary" :disabled="saving" @click="submitForm">
          {{ saving ? "保存中..." : editingId ? "更新商品" : "创建商品" }}
        </button>
        <button class="button button-secondary" @click="resetForm">清空</button>
      </div>

      <p v-if="successMessage" class="status-success">{{ successMessage }}</p>
      <p v-if="errorMessage" class="status-error">{{ errorMessage }}</p>
    </article>
  </section>
</template>
