import { http } from "./http";
import type { Category, Product, StorefrontResponse } from "../types";

export async function getStorefront() {
  const { data } = await http.get<StorefrontResponse>("/api/storefront.php");
  return data;
}

export async function getProducts(keyword = "") {
  const { data } = await http.get<Product[]>("/api/products.php", {
    params: keyword ? { keyword } : {}
  });
  return data;
}

export async function getProductDetail(id: number | string) {
  const { data } = await http.get<Product>("/api/product.php", {
    params: { id }
  });
  return data;
}

export async function getCategories() {
  const { data } = await http.get<Category[]>("/api/categories.php");
  return data;
}
