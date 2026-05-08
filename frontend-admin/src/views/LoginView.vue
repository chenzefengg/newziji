<script setup lang="ts">
import { reactive, ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth";

const router = useRouter();
const authStore = useAuthStore();
const errorMessage = ref("");

const form = reactive({
  username: "admin",
  password: "admin123456"
});

async function submit() {
  errorMessage.value = "";

  try {
    await authStore.signIn(form.username.trim(), form.password);
    router.push({ name: "dashboard" });
  } catch (error) {
    errorMessage.value = error instanceof Error ? error.message : "登录失败";
  }
}
</script>

<template>
  <div class="login-shell">
    <section class="login-card">
      <p class="eyebrow">Backend Login</p>
      <h1>登录商城后台</h1>
      <p class="login-copy">
        这个后台前端已经升级到 Vue 3 + TypeScript，并直接对接当前的 PHP Session 登录接口。
      </p>

      <label class="field">
        <span>用户名</span>
        <input v-model="form.username" type="text" />
      </label>

      <label class="field">
        <span>密码</span>
        <input v-model="form.password" type="password" @keyup.enter="submit" />
      </label>

      <button class="button button-primary full-width" :disabled="authStore.loading" @click="submit">
        {{ authStore.loading ? "登录中..." : "登录后台" }}
      </button>
      <p class="login-hint">默认账号：admin / admin123456</p>
      <p v-if="errorMessage" class="status-error">{{ errorMessage }}</p>
    </section>
  </div>
</template>
