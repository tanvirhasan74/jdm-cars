import Link from "next/link";
import { notFound } from "next/navigation";
import { fetchCar, formatMileage, formatPrice } from "@/lib/api";
import { InquiryForm } from "./InquiryForm";

export default async function CarDetailPage({
  params,
}: {
  params: Promise<{ id: string }>;
}) {
  const { id } = await params;

  let car;
  try {
    const res = await fetchCar(id);
    car = res.data;
  } catch {
    return (
      <div className="max-w-3xl mx-auto px-6 py-20 text-center">
        <p className="text-red-600">Could not load this car. Is the API running?</p>
      </div>
    );
  }

  if (!car) notFound();

  const specs: Array<[string, string | null]> = [
    ["Stock no.", car.stock_no],
    ["Year", String(car.year)],
    ["Mileage", formatMileage(car.mileage)],
    ["Engine", car.engine],
    ["Transmission", car.transmission],
    ["Fuel", car.fuel_type],
    ["Color", car.color],
    ["Auction grade", car.auction_grade],
    ["Location", car.location],
    ["Chassis no.", car.chassis_no],
  ];

  return (
    <div className="max-w-6xl mx-auto px-6 py-8">
      <Link href="/inventory" className="text-sm text-zinc-500 hover:text-amber-600">
        ← Back to inventory
      </Link>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-10 mt-6">
        <div>
          <div className="aspect-[16/10] rounded-lg overflow-hidden bg-zinc-100 dark:bg-zinc-800">
            {car.images.length > 0 ? (
              // eslint-disable-next-line @next/next/no-img-element
              <img
                src={car.images[0].url}
                alt={`${car.year} ${car.manufacturer} ${car.model}`}
                className="w-full h-full object-cover"
              />
            ) : (
              <div className="w-full h-full flex items-center justify-center text-zinc-400">
                No image
              </div>
            )}
          </div>

          {car.images.length > 1 && (
            <div className="grid grid-cols-4 gap-2 mt-3">
              {car.images.slice(1).map((img) => (
                // eslint-disable-next-line @next/next/no-img-element
                <img
                  key={img.id}
                  src={img.url}
                  alt=""
                  className="aspect-square object-cover rounded-md"
                />
              ))}
            </div>
          )}
        </div>

        <div className="space-y-6">
          <div>
            <div className="text-xs uppercase tracking-wider text-zinc-500">
              {car.status}
            </div>
            <h1 className="text-3xl font-semibold tracking-tight mt-1">
              {car.year} {car.manufacturer} {car.model}
            </h1>
            <div className="text-2xl font-semibold text-amber-600 mt-3">
              {formatPrice(car.price)}
            </div>
          </div>

          {car.description && (
            <p className="text-zinc-700 dark:text-zinc-300 leading-relaxed">
              {car.description}
            </p>
          )}

          <dl className="grid grid-cols-2 gap-y-2 text-sm border-t border-zinc-200 dark:border-zinc-800 pt-4">
            {specs
              .filter(([, v]) => v && v !== "—")
              .map(([k, v]) => (
                <div key={k} className="contents">
                  <dt className="text-zinc-500">{k}</dt>
                  <dd className="font-medium">{v}</dd>
                </div>
              ))}
          </dl>

          {car.auction_information && (
            <div className="border-t border-zinc-200 dark:border-zinc-800 pt-4">
              <h3 className="text-sm font-semibold mb-2">Auction information</h3>
              <dl className="grid grid-cols-2 gap-y-1 text-sm">
                <dt className="text-zinc-500">Auction house</dt>
                <dd>{car.auction_information.auction_house}</dd>
                {car.auction_information.inspection_grade && (
                  <>
                    <dt className="text-zinc-500">Inspection grade</dt>
                    <dd>{car.auction_information.inspection_grade}</dd>
                  </>
                )}
                {car.auction_information.repair_history && (
                  <>
                    <dt className="text-zinc-500">Repair history</dt>
                    <dd>{car.auction_information.repair_history}</dd>
                  </>
                )}
              </dl>
            </div>
          )}
        </div>
      </div>

      <div className="mt-12 max-w-2xl">
        <h2 className="text-xl font-semibold mb-2">Inquire about this car</h2>
        <p className="text-sm text-zinc-500 mb-6">
          We&apos;ll reply with shipping options and a quotation for your country.
        </p>
        <InquiryForm carId={car.id} />
      </div>
    </div>
  );
}
