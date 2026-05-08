export interface Product {
  id: number;
  name: string;
  category: string;
  price: number | string;
  stock: number | string;
  description: string;
  image_url?: string;
  created_at?: string;
  updated_at?: string;
}

export interface Category {
  id: number;
  name: string;
  slug: string;
  description: string;
  cover_image?: string;
  product_count?: number;
}

export interface Banner {
  id: string;
  title: string;
  subtitle: string;
  cta: string;
  link: string;
}

export interface HighlightCard {
  id: string;
  title: string;
  value: string;
  description: string;
}

export interface StorefrontStats {
  productCount: number;
  categoryCount: number;
  orderCount: number;
  memberCount: number;
}

export interface StorefrontResponse {
  banners: Banner[];
  categories: Category[];
  featuredProducts: Product[];
  hotProducts: Product[];
  latestProducts: Product[];
  highlights: HighlightCard[];
  stats: StorefrontStats;
}

export interface CartItem {
  id: number;
  name: string;
  category: string;
  price: number;
  stock: number;
  image_url?: string;
  quantity: number;
}

export interface OrderItemPayload {
  product_id: number;
  quantity: number;
}

export interface CreateOrderPayload {
  customer_name: string;
  phone: string;
  address: string;
  note: string;
  items: OrderItemPayload[];
}

export interface OrderItem {
  id?: number;
  product_id: number;
  product_name: string;
  price: number;
  quantity: number;
  image_url?: string;
  subtotal: number;
}

export interface Order {
  id: number;
  order_no: string;
  customer_name: string;
  phone: string;
  address: string;
  note: string;
  status: string;
  total_amount: number;
  created_at: string;
  items: OrderItem[];
}
