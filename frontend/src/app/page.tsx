import Link from "next/link";
import { CarCard } from "@/components/CarCard";
import { fetchCars } from "@/lib/api";

export default async function Home() {
  let featured: Awaited<ReturnType<typeof fetchCars>> | null = null;
  let error: string | null = null;
  try {
    featured = await fetchCars({ sort: "-created_at" });
  } catch (e) {
    error = e instanceof Error ? e.message : "Failed to load cars";
  }

  return (
    <>
      <section className="border-b border-zinc-200 dark:border-zinc-800">
        <div className="max-w-6xl mx-auto px-6 py-20 text-center space-y-6">
          <h1 className="text-4xl md:text-5xl font-semibold tracking-tight">
            Japanese cars, exported worldwide.
          </h1>
          <p className="text-lg text-zinc-600 dark:text-zinc-400 max-w-2xl mx-auto">
            Hand-picked performance, classic, and everyday Japanese vehicles
            sourced from auction and consignment, ready for export.
          </p>
          <div className="flex justify-center gap-3 pt-2">
            <Link
              href="/inventory"
              className="px-6 py-3 rounded-md bg-amber-500 hover:bg-amber-600 text-white font-medium transition"
            >
              Browse inventory
            </Link>
          </div>
        </div>
      </section>

      <section className="max-w-6xl mx-auto px-6 py-12">
        <div className="flex items-end justify-between mb-6">
          <h2 className="text-2xl font-semibold">Latest arrivals</h2>
          <Link href="/inventory" className="text-sm text-amber-600 hover:underline">
            View all →
          </Link>
        </div>

        {error && (
          <div className="rounded-md border border-red-200 bg-red-50 dark:bg-red-950/30 dark:border-red-900 p-4 text-sm text-red-700 dark:text-red-300">
            Could not reach the API: {error}. Make sure the Laravel server is running on port 8000.
          </div>
        )}

        {featured && (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {featured.data.slice(0, 6).map((car) => (
              <CarCard key={car.id} car={car} />
            ))}
          </div>
        )}
      </section>
    </>
  );
}
