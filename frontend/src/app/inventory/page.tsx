import { CarCard } from "@/components/CarCard";
import { fetchCars, type CarFilters } from "@/lib/api";

type SearchParams = Promise<{
  q?: string;
  manufacturer?: string;
  year_min?: string;
  year_max?: string;
  price_max?: string;
  sort?: string;
  page?: string;
}>;

export default async function InventoryPage({
  searchParams,
}: {
  searchParams: SearchParams;
}) {
  const filters = (await searchParams) as CarFilters;

  let result: Awaited<ReturnType<typeof fetchCars>> | null = null;
  let error: string | null = null;
  try {
    result = await fetchCars(filters);
  } catch (e) {
    error = e instanceof Error ? e.message : "Failed to load cars";
  }

  return (
    <div className="max-w-6xl mx-auto px-6 py-10">
      <h1 className="text-3xl font-semibold mb-6">Inventory</h1>

      <form className="grid grid-cols-1 md:grid-cols-5 gap-3 mb-8 p-4 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
        <input
          name="q"
          placeholder="Search make / model / stock"
          defaultValue={filters.q ?? ""}
          className="md:col-span-2 px-3 py-2 rounded-md border border-zinc-300 dark:border-zinc-700 bg-transparent text-sm"
        />
        <input
          name="year_min"
          type="number"
          placeholder="Year min"
          defaultValue={filters.year_min ?? ""}
          className="px-3 py-2 rounded-md border border-zinc-300 dark:border-zinc-700 bg-transparent text-sm"
        />
        <input
          name="price_max"
          type="number"
          placeholder="Max price (USD)"
          defaultValue={filters.price_max ?? ""}
          className="px-3 py-2 rounded-md border border-zinc-300 dark:border-zinc-700 bg-transparent text-sm"
        />
        <button className="px-4 py-2 rounded-md bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium transition">
          Search
        </button>
      </form>

      {error && (
        <div className="rounded-md border border-red-200 bg-red-50 dark:bg-red-950/30 dark:border-red-900 p-4 text-sm text-red-700 dark:text-red-300">
          {error}
        </div>
      )}

      {result && result.data.length === 0 && (
        <div className="text-center py-20 text-zinc-500">No cars match your filters.</div>
      )}

      {result && result.data.length > 0 && (
        <>
          <div className="text-sm text-zinc-500 mb-4">
            Showing {result.data.length} of {result.meta?.total ?? result.data.length} cars
          </div>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {result.data.map((car) => (
              <CarCard key={car.id} car={car} />
            ))}
          </div>
        </>
      )}
    </div>
  );
}
