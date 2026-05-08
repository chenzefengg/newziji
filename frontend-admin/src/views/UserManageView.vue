<script setup lang="ts">
import { onMounted, ref } from "vue";
import { getUsers } from "../api/admin";
import type { CustomerProfile } from "../types";
import { formatCurrency } from "../utils/format";

const loading = ref(true);
const users = ref<CustomerProfile[]>([]);

async function loadUsers() {
  loading.value = true;

  try {
    users.value = await getUsers();
  } catch {
    users.value = [];
  } finally {
    loading.value = false;
  }
}

onMounted(loadUsers);
</script>

<template>
  <section class="panel-card">
    <div class="panel-head">
      <div>
        <p class="eyebrow">Users</p>
        <h3>用户管理</h3>
      </div>
    </div>

    <div v-if="loading" class="panel-empty slim">正在加载用户数据...</div>
    <div v-else-if="users.length === 0" class="panel-empty slim">暂无用户数据</div>
    <div v-else class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>用户名称</th>
            <th>手机号</th>
            <th>城市</th>
            <th>会员等级</th>
            <th>订单数</th>
            <th>消费额</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="user in users" :key="user.id">
            <td>#{{ user.id }}</td>
            <td>{{ user.name }}</td>
            <td>{{ user.phone }}</td>
            <td>{{ user.city }}</td>
            <td>{{ user.level }}</td>
            <td>{{ user.total_orders }}</td>
            <td>{{ formatCurrency(user.total_spent) }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>
