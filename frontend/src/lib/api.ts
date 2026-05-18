export const API_URL = process.env.API_URL ?? process.env.NEXT_PUBLIC_API_URL ?? "http://localhost:8000";

export type CarSummary = {
  id: number;
  stock_no: string;
  manufacturer: string;
  model: string;
  year: number;
  mileage: number | null;
  price: number | null;
  status: string;
  primary_image: string | null;
};

export type CarImage = {
  id: number;
  url: string;
  sort_order: number;
};

export type AuctionInformation = {
  auction_house: string;
  auction_date: string | null;
  inspection_grade: string | null;
  repair_history: string | null;
};

export type CarDetail = {
  id: number;
  stock_no: string;
  chassis_no: string | null;
  manufacturer: string;
  model: string;
  year: number;
  mileage: number | null;
  engine: string | null;
  transmission: string | null;
  fuel_type: string | null;
  auction_grade: string | null;
  color: string | null;
  price: number | null;
  status: string;
  location: string | null;
  description: string | null;
  images: CarImage[];
  auction_information: AuctionInformation | null;
};

export type Paginated<T> = {
  data: T[];
  meta: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
};

export type CarFilters = {
  q?: string;
  manufacturer?: string;
  year_min?: string;
  year_max?: string;
  price_max?: string;
  sort?: string;
  page?: string;
};

export async function fetchCars(filters: CarFilters = {}): Promise<Paginated<CarSummary>> {
  const params = new URLSearchParams();
  for (const [key, value] of Object.entries(filters)) {
    if (value) params.set(key, value);
  }
  const url = `${API_URL}/api/cars${params.toString() ? `?${params}` : ""}`;
  const res = await fetch(url, { cache: "no-store" });
  if (!res.ok) throw new Error(`Failed to load cars: ${res.status}`);
  return res.json();
}

export async function fetchCar(id: string | number): Promise<{ data: CarDetail }> {
  const res = await fetch(`${API_URL}/api/cars/${id}`, { cache: "no-store" });
  if (!res.ok) {
    if (res.status === 404) return { data: null as unknown as CarDetail };
    throw new Error(`Failed to load car: ${res.status}`);
  }
  return res.json();
}

export function formatPrice(price: number | null): string {
  if (price === null) return "Price on request";
  return new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
    maximumFractionDigits: 0,
  }).format(price);
}

export function formatMileage(km: number | null): string {
  if (km === null) return "—";
  return `${new Intl.NumberFormat("en-US").format(km)} km`;
}
