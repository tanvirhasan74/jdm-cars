"use client";

import { useState, useTransition } from "react";
import { submitInquiry } from "./actions";

export function InquiryForm({ carId }: { carId: number }) {
  const [pending, startTransition] = useTransition();
  const [result, setResult] = useState<{ ok: boolean; message: string } | null>(null);

  function handleSubmit(formData: FormData) {
    setResult(null);
    startTransition(async () => {
      const r = await submitInquiry(carId, formData);
      setResult(r);
    });
  }

  return (
    <form action={handleSubmit} className="space-y-4">
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        <input
          name="guest_name"
          required
          placeholder="Your name"
          className="px-3 py-2 rounded-md border border-zinc-300 dark:border-zinc-700 bg-transparent text-sm"
        />
        <input
          name="guest_email"
          type="email"
          required
          placeholder="Email"
          className="px-3 py-2 rounded-md border border-zinc-300 dark:border-zinc-700 bg-transparent text-sm"
        />
        <input
          name="guest_phone"
          placeholder="Phone (optional)"
          className="px-3 py-2 rounded-md border border-zinc-300 dark:border-zinc-700 bg-transparent text-sm"
        />
        <input
          name="guest_country"
          placeholder="Destination country"
          className="px-3 py-2 rounded-md border border-zinc-300 dark:border-zinc-700 bg-transparent text-sm"
        />
      </div>
      <textarea
        name="message"
        required
        rows={4}
        placeholder="What would you like to know about this vehicle?"
        className="w-full px-3 py-2 rounded-md border border-zinc-300 dark:border-zinc-700 bg-transparent text-sm"
      />
      <div className="flex items-center gap-3">
        <button
          type="submit"
          disabled={pending}
          className="px-5 py-2 rounded-md bg-amber-500 hover:bg-amber-600 disabled:opacity-50 text-white text-sm font-medium transition"
        >
          {pending ? "Sending..." : "Send inquiry"}
        </button>
        {result && (
          <span
            className={`text-sm ${
              result.ok ? "text-green-600" : "text-red-600"
            }`}
          >
            {result.message}
          </span>
        )}
      </div>
    </form>
  );
}
