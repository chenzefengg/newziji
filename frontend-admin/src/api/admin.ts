import { http } from "./http";
import type {
  AdminUser,
  Category,
  CustomerProfile,
  DashboardStats,
  Order,
  Product
} from "../types";

export async function login(payload: { username: string; password: string }) {
  const { data } = await http.post<{ message: string; user: AdminUser }>(
    "/api/login.php",
    payload
  );
  return data;
}

export async function getAuth() {
  const { data } = await http.get<{ authenticated: boolean; user: AdminUser | null }>(
    "/api/auth.php"
  );
  return data;
}

export async function logout() {
  const { data } = await http.post<{ message: string }>("/api/logout.php", {});
  return data;
}

export async function getDashboard() {
  const { data } = await http.get<DashboardStats>("/api/dashboard.php");
  return data;
}

export async function getProducts(keyword = "") {
  const { data } = await http.get<Product[]>("/api/products.php", {
    params: keyword ? { keyword } : {}
  });
  return data;
}

export async function createProduct(payload: FormData) {
  const { data } = await http.post<Product>("/api/products.php", payload, {
    headers: {
      "Content-Type": "multipart/form-data"
    }
  });
  return data;
}

export async function updateProduct(id: number, payload: FormData) {
  const { data } = await http.post<Product>(`/api/product.php?id=${id}`, payload, {
    headers: {
      "Content-Type": "multipart/form-data",
      "X-HTTP-Method-Override": "PUT"
    }
  });
  return data;
}

export async function deleteProduct(id: number) {
  const { data } = await http.delete<{ message: string }>(`/api/product.php?id=${id}`);
  return data;
}

export async function getCategories() {
  const { data } = await http.get<Category[]>("/api/categories.php");
  return data;
}

export async function getOrders() {
  const { data } = await http.get<Order[]>("/api/orders.php");
  return data;
}

export async function getUsers() {
  const { data } = await http.get<CustomerProfile[]>("/api/users.php");
  return data;
}
