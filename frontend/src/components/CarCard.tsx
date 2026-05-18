import Link from "next/link";
import type { CarSummary } from "@/lib/api";
import { formatMileage, formatPrice } from "@/lib/api";

export function CarCard({ car }: { car: CarSummary }) {
  return (
    <Link
      href={`/cars/${car.id}`}
      className="group block rounded-lg overflow-hidden border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:shadow-md hover:-translate-y-0.5 transition"
    >
      <div className="aspect-[16/10] bg-zinc-100 dark:bg-zinc-800 overflow-hidden">
        {car.primary_image ? (
          // eslint-disable-next-line @next/next/no-img-element
          <img
            src={car.primary_image}
            alt={`${car.year} ${car.manufacturer} ${car.model}`}
            className="w-full h-full object-cover group-hover:scale-105 transition"
          />
        ) : (
          <div className="w-full h-full flex items-center justify-center text-zinc-400 text-sm">
            No image
          </div>
        )}
      </div>
      <div className="p-4 space-y-1">
        <div className="text-xs text-zinc-500">
          {car.stock_no} · {car.status}
        </div>
        <div className="font-semibold">
          {car.year} {car.manufacturer} {car.model}
        </div>
        <div className="flex items-center justify-between text-sm">
          <span className="text-zinc-500">{formatMileage(car.mileage)}</span>
          <span className="font-medium text-amber-600">{formatPrice(car.price)}</span>
        </div>
      </div>
    </Link>
  );
}
